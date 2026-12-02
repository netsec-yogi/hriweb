<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Meeting;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Inertia\Inertia;
use Inertia\Response;

class MeetingController extends Controller
{
    public function index(?string $discipline = null): Response
    {
        $meetings = Meeting::live()
            ->when($discipline, fn ($q) => $q->whereHas('disciplines', fn ($w) => $w->whereRaw('lower(slug) = ?', [strtolower($discipline)])))
            ->orderByDesc('start_date')->paginate(30)->through(fn ($m) => self::present($m));

        return Inertia::render('Site/Meetings', [
            'meetings' => $meetings,
            'seo' => Seo::make('Conferences, Schools & Workshops', 'Academic meetings organised by the Harish-Chandra Research Institute.', null, [],
                [['label' => 'Home', 'url' => '/'], ['label' => 'Events']]),
        ]);
    }

    public static function present(Meeting $m): array
    {
        return ['id' => $m->id, 'name' => $m->name, 'kind' => $m->kind, 'scope' => $m->scope, 'start' => $m->start_date?->toDateString(),
            'end' => $m->end_date?->toDateString(), 'url' => $m->url, 'description' => MediaRenderer::html($m->description),
            'image' => MediaRenderer::one($m->image_media_id)];
    }
}
