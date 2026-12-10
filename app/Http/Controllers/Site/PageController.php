<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\Meeting;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Redirect;
use App\Models\Talk;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class PageController extends Controller
{
    /** Fallback for every URL not handled by a dedicated route: redirects → CMS page → legacy file → 404. */
    public function resolve(Request $request, LegacyAssetController $assets)
    {
        $raw = '/'.ltrim($request->path(), '/');
        $path = Page::normalizePath($raw);

        $redirect = Redirect::whereIn('from_path', array_unique([$raw, $path, rtrim($path, '/')]))->first();
        if ($redirect) {
            $redirect->increment('hits', 1, ['last_hit_at' => now()]);
            abort_if($redirect->status_code === 410, 410);

            return redirect($redirect->to_url, $redirect->status_code);
        }

        $page = Page::live()->where('path', $path)->first();
        if ($page) {
            return $this->render($page);
        }

        // Legacy ~user directories and apps (e-tenders, vigilance, RECAPP …) live on the old server.
        $origin = config('hri.legacy_origin');
        if ($origin && parse_url($origin, PHP_URL_HOST) !== $request->getHost() && collect(config('hri.legacy_origin_prefixes', []))->contains(fn ($p) => str_starts_with($request->getPathInfo(), $p) || $request->getPathInfo() === rtrim($p, '/'))) {
            $qs = $request->getQueryString();

            return redirect()->away($origin.$request->getPathInfo().($qs ? '?'.$qs : ''), 301);
        }

        return $assets->serve($raw);
    }

    public function render(Page $page, bool $preview = false)
    {
        $crumbs = $this->breadcrumbs($page);

        return Inertia::render('Site/Page', [
            'page' => ['title' => $page->title, 'summary' => $page->summary, 'layout' => $page->layout, 'locale' => $page->locale,
                'path' => $page->path, 'updated' => $page->updated_at?->toDateString(), 'alternate' => $this->alternate($page)],
            'sections' => self::hydrate($page->sections),
            'siblings' => $this->siblings($page),
            'preview' => $preview,
            'seo' => Seo::make($page->title, $page->seo['description'] ?? $page->summary, $page->path,
                [['@type' => 'WebPage', 'name' => $page->title, 'inLanguage' => $page->locale, 'isPartOf' => ['@id' => rtrim(config('app.url'), '/').'/#org']]],
                $crumbs, $preview || ($page->seo['noindex'] ?? false), MediaRenderer::absolute($page->seo['og_image'] ?? null) ?? self::firstImage($page->sections)),
        ])->toResponse(request())->withHeaders($preview ? ['Cache-Control' => 'no-store', 'X-Robots-Tag' => 'noindex'] : []);
    }

    /** First image used on the page (hero, image block, gallery), for social cards. */
    private static function firstImage(array $sections): ?string
    {
        foreach ($sections as $s) {
            $ref = $s['data']['image'] ?? $s['data']['src'] ?? ($s['data']['items'][0]['media'] ?? null);
            if (is_numeric($ref)) {
                return MediaRenderer::absolute($ref);
            }
        }

        return null;
    }

    /** Resolve automatic blocks to data at request time; drop hidden blocks. */
    public static function hydrate(array $sections): array
    {
        $sections = MediaRenderer::sections(array_values(array_filter($sections, fn ($s) => $s['visible'] ?? true)));

        return collect($sections)->map(function ($s) {
            $d = $s['data'] ?? [];
            $s['items'] = match ($s['type']) {
                'latest_news' => NewsItem::live()->where('is_archived', false)->orderByDesc('news_date')->limit($d['limit'] ?? 5)->get()->map(fn ($n) => NewsController::present($n))->all(),
                'upcoming_talks' => Talk::live()->with('affiliation:id,name', 'discipline:id,name')->whereDate('talk_date', '>=', today())
                    ->when($d['discipline'] ?? null, fn ($q, $disc) => $q->whereHas('discipline', fn ($w) => $w->where('slug', $disc)))
                    ->orderBy('talk_date')->limit($d['limit'] ?? 5)->get()->map(fn ($t) => TalkController::present($t))->all(),
                'upcoming_meetings' => Meeting::live()->orderByDesc('start_date')->limit($d['limit'] ?? 4)->get()->map(fn ($m) => MeetingController::present($m))->all(),
                'people_list' => PeopleController::listing($d['discipline'] ?? 'Physics', $d['group'] ?? 'fac'),
                'documents' => Document::where('is_public', true)->where('category', $d['category'] ?? '')->latest()->limit(100)->get()
                    ->map(fn ($doc) => ['title' => $doc->title, 'url' => $doc->url(), 'mime' => $doc->mime, 'size' => $doc->size])->all(),
                default => null,
            };

            return $s;
        })->values()->all();
    }

    private function breadcrumbs(Page $page): array
    {
        $crumbs = [['label' => $page->locale === 'hi' ? 'मुखपृष्ठ' : 'Home', 'url' => '/']];
        $segments = array_values(array_filter(explode('/', trim($page->path, '/')), fn ($s) => $s !== 'hi'));
        $acc = '';
        foreach (array_slice($segments, 0, -1) as $seg) {
            $acc .= '/'.$seg;
            $parent = Page::live()->where('path', $acc.'/')->value('title');
            $crumbs[] = ['label' => $parent ?? Str::headline($seg), 'url' => $parent ? $acc.'/' : null];
        }
        $crumbs[] = ['label' => $page->title];

        return $crumbs;
    }

    private function siblings(Page $page): array
    {
        if ($page->layout !== 'standard') {
            return [];
        }
        $parent = dirname(rtrim($page->path, '/'));
        $prefix = $parent === '/' ? '/' : $parent.'/';

        return Page::live()->where('locale', $page->locale)->where('path', 'like', addcslashes($prefix, '%_').'%')->orderBy('path')->limit(200)
            ->get(['title', 'path'])->filter(fn ($p) => substr_count(trim($p->path, '/'), '/') === substr_count(trim($page->path, '/'), '/') && $prefix !== '/')
            ->map(fn ($p) => ['label' => $p->title, 'url' => $p->path, 'current' => $p->path === $page->path])->values()->all();
    }

    private function alternate(Page $page): ?string
    {
        $alt = $page->locale === 'hi' ? preg_replace('#hi/$#', '', $page->path) : $page->path.'hi/';

        return Page::live()->where('path', $alt)->exists() ? $alt : null;
    }
}
