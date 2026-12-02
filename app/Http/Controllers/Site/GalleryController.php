<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function index(): Response
    {
        $galleries = Gallery::live()->orderByDesc('published_at')->get();
        MediaRenderer::load($galleries->map(fn ($g) => $g->items[0]['media'] ?? null));

        return Inertia::render('Site/Gallery/Index', [
            'galleries' => $galleries->map(fn ($g) => ['title' => $g->title, 'url' => "/gallery/{$g->slug}/", 'count' => count($g->items),
                'cover' => MediaRenderer::one($g->items[0]['media'] ?? null, $g->items[0]['alt'] ?? null)])->all(),
            'seo' => Seo::make('Photo galleries', 'Photographs of the Harish-Chandra Research Institute campus, events and people.', '/gallery/', [],
                [['label' => 'Home', 'url' => '/'], ['label' => 'Galleries']]),
        ]);
    }

    public function show(string $slug): Response
    {
        $g = Gallery::live()->where('slug', $slug)->firstOrFail();
        MediaRenderer::load(array_column($g->items, 'media'));
        $items = array_values(array_filter(array_map(fn ($it) => MediaRenderer::one($it['media'], $it['alt'] ?? null, $it['caption'] ?? null), $g->items)));

        return Inertia::render('Site/Gallery/Show', [
            'gallery' => ['title' => $g->title, 'description' => MediaRenderer::html($g->description), 'items' => $items],
            'seo' => Seo::make($g->title, strip_tags((string) $g->description) ?: "{$g->title} — photo gallery, HRI.", "/gallery/{$g->slug}/", [],
                [['label' => 'Home', 'url' => '/'], ['label' => 'Galleries', 'url' => '/gallery/'], ['label' => $g->title]],
                image: MediaRenderer::absolute($g->items[0]['media'] ?? null)),
        ]);
    }
}
