<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Talk;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        // Editable homepage blocks live in the CMS page with path "/" (managed in Admin → Pages).
        $page = Page::live()->where('path', '/')->first();

        $data = Cache::remember('home:feeds:v'.MediaRenderer::cacheVersion(), 300, fn () => [
            'talks' => Talk::live()->with('affiliation:id,name', 'discipline:id,name')->whereDate('talk_date', '>=', today())->orderBy('talk_date')->limit(6)->get()
                ->map(fn ($t) => TalkController::present($t))->all(),
            'meetings' => Meeting::live()->where(fn ($q) => $q->whereDate('end_date', '>=', today())->orWhereDate('start_date', '>=', today()))
                ->orderBy('start_date')->limit(4)->get()->map(fn ($m) => MeetingController::present($m))->all(),
            'news' => NewsItem::live()->where('locale', 'en')->where('is_archived', false)->orderByDesc('news_date')->limit(6)->get()
                ->map(fn ($n) => NewsController::present($n))->all(),
        ]);

        return Inertia::render('Site/Home', $data + [
            'sections' => $page ? PageController::hydrate($page->sections) : null,
            'seo' => Seo::make('Harish-Chandra Research Institute', $page?->summary, '/', [Seo::organization(),
                ['@type' => 'WebSite', 'url' => rtrim(config('app.url'), '/').'/', 'name' => 'Harish-Chandra Research Institute',
                    'potentialAction' => ['@type' => 'SearchAction', 'target' => rtrim(config('app.url'), '/').'/search?q={q}', 'query-input' => 'required name=q']]]),
        ]);
    }
}
