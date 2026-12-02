<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\Discipline;
use App\Models\Gallery;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Person;
use App\Support\Seo;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Inertia\Inertia;

class SitemapController extends Controller
{
    public function xml(): Response
    {
        $xml = Cache::remember('sitemap.xml', 3600, function () {
            $base = rtrim(config('app.url'), '/');
            $urls = collect($this->entries())->map(fn ($e) => '<url><loc>'.htmlspecialchars($base.$e['url'], ENT_XML1).'</loc>'.($e['lastmod'] ? '<lastmod>'.$e['lastmod'].'</lastmod>' : '').'</url>');

            return '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls->implode('')."</urlset>\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function html(): \Inertia\Response
    {
        $tree = collect($this->entries())->where('section', '!=', 'People')->groupBy('section');

        return Inertia::render('Site/Sitemap', ['sections' => $tree,
            'seo' => Seo::make('Sitemap', 'Every section of the HRI website.', '/sitemap/', [], [['label' => 'Home', 'url' => '/'], ['label' => 'Sitemap']])]);
    }

    public function robots(): Response
    {
        $prod = app()->environment('production');
        $body = $prod
            ? "User-agent: *\nDisallow: /search\nDisallow: /".config('hri.admin_prefix')."\n\nSitemap: ".rtrim(config('app.url'), '/')."/sitemap.xml\n"
            : "User-agent: *\nDisallow: /\n"; // never index staging

        return response($body, 200, ['Content-Type' => 'text/plain']);
    }

    private function entries(): array
    {
        $e = [['url' => '/', 'title' => 'Home', 'section' => 'Institute', 'lastmod' => null]];
        foreach (Page::live()->where('locale', 'en')->orderBy('path')->get(['path', 'title', 'updated_at']) as $p) {
            if (($p->seo['noindex'] ?? false) || $p->path === '/') {
                continue;
            }
            $e[] = ['url' => $p->path, 'title' => $p->title, 'section' => Str::headline(explode('/', trim($p->path, '/'))[0] ?: 'Institute'), 'lastmod' => $p->updated_at->toDateString()];
        }
        foreach (Discipline::all() as $d) {
            $e[] = ['url' => "/people/{$d->slug}/", 'title' => "People: {$d->name}", 'section' => 'Directory', 'lastmod' => null];
            foreach (array_keys(Designation::GROUPS) as $g) {
                $e[] = ['url' => "/people/{$d->slug}/$g/", 'title' => Designation::GROUPS[$g]." ({$d->name})", 'section' => 'People', 'lastmod' => null];
            }
        }
        foreach (['/seminars/' => 'Seminars', '/colloquia/' => 'Colloquia', '/events/' => 'Conferences & workshops', '/news/' => 'News', '/tenders/' => 'Tenders',
            '/academics/mathematics/publications/' => 'Mathematics publications', '/academics/physics/publications/' => 'Physics publications', '/tele-directory/' => 'Telephone directory'] as $u => $t) {
            $e[] = ['url' => $u, 'title' => $t, 'section' => 'Activities', 'lastmod' => null];
        }
        Person::public()->with('currentPositions.discipline')->chunk(500, function ($people) use (&$e) {
            foreach ($people as $p) {
                if ($d = $p->currentPositions->first()?->discipline) {
                    $e[] = ['url' => "/people/{$d->slug}/{$p->slug}/", 'title' => $p->full_name, 'section' => 'People', 'lastmod' => $p->updated_at?->toDateString()];
                }
            }
        });
        foreach (NewsItem::live()->whereNull('url')->latest('news_date')->limit(500)->get(['slug', 'updated_at']) as $n) {
            $e[] = ['url' => "/news/{$n->slug}", 'title' => $n->slug, 'section' => 'News', 'lastmod' => $n->updated_at->toDateString()];
        }
        $galleries = Gallery::live()->get(['slug', 'title', 'updated_at']);
        if ($galleries->isNotEmpty()) {
            $e[] = ['url' => '/gallery/', 'title' => 'Photo galleries', 'section' => 'Galleries', 'lastmod' => null];
        }
        foreach ($galleries as $g) {
            $e[] = ['url' => "/gallery/{$g->slug}/", 'title' => $g->title, 'section' => 'Galleries', 'lastmod' => $g->updated_at->toDateString()];
        }

        return $e;
    }
}
