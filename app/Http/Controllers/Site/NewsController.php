<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\NewsItem;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    public function index(string $mode = 'current', string $locale = 'en'): Response
    {
        $items = NewsItem::live()->where('locale', $locale)
            ->when($mode === 'current', fn ($q) => $q->where('is_archived', false))
            ->when($mode === 'archive', fn ($q) => $q->where('is_archived', true))
            ->when($mode === 'awards', fn ($q) => $q->where('kind', 'award'))
            ->orderByDesc('news_date')->paginate(20)->through(fn ($n) => self::present($n));
        $title = ['current' => 'News & Announcements', 'archive' => 'News Archive', 'awards' => 'Awards & Honours'][$mode];

        return Inertia::render('Site/News/Index', ['items' => $items, 'title' => $locale === 'hi' ? 'समाचार' : $title,
            'seo' => Seo::make($title, "$title from the Harish-Chandra Research Institute.", null, [], [['label' => 'Home', 'url' => '/'], ['label' => $title]])]);
    }

    public function show(string $slug): Response
    {
        $n = NewsItem::live()->where('slug', $slug)->firstOrFail();

        return Inertia::render('Site/News/Show', ['item' => self::present($n),
            'seo' => Seo::make($n->title, $n->body, "/news/{$n->slug}", [['@type' => 'NewsArticle', 'headline' => $n->title, 'datePublished' => $n->news_date?->toDateString(),
                'publisher' => ['@id' => rtrim(config('app.url'), '/').'/#org'], 'image' => MediaRenderer::absolute($n->image_media_id)]],
                [['label' => 'Home', 'url' => '/'], ['label' => 'News', 'url' => '/news/'], ['label' => $n->title]], image: MediaRenderer::absolute($n->image_media_id))]);
    }

    public static function present(NewsItem $n): array
    {
        return ['title' => $n->title, 'date' => $n->news_date?->toDateString(), 'kind' => $n->kind, 'body' => MediaRenderer::html($n->body),
            'image' => MediaRenderer::one($n->image_media_id),
            'url' => $n->url ?: "/news/{$n->slug}", 'external' => (bool) $n->url, 'isNew' => $n->news_date?->gt(now()->subDays(14)) ?? false];
    }
}
