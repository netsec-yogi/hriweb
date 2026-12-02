<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Discipline;
use App\Models\Talk;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TalkController extends Controller
{
    private const TITLES = [
        'seminar' => 'Seminars', 'colloquium' => 'Colloquia', 'foundation-day' => 'Foundation Day Lectures', 'triveni' => 'Triveni Lectures',
        'mehta' => 'B. N. Mehta Memorial Lectures', 'harish-chandra' => 'Harish-Chandra Memorial Lectures', null => 'Seminars & Colloquia',
    ];

    public function index(Request $request, ?string $category = null, ?string $discipline = null): Response
    {
        $disc = $discipline ? Discipline::whereRaw('lower(slug) = ?', [strtolower($discipline)])->firstOrFail() : null;
        $when = $request->query('when') === 'past' ? 'past' : 'upcoming';
        $talks = Talk::live()->with('affiliation:id,name', 'discipline:id,name')
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($disc, fn ($q) => $q->where('discipline_id', $disc->id))
            ->when($when === 'upcoming', fn ($q) => $q->whereDate('talk_date', '>=', today())->orderBy('talk_date'))
            ->when($when === 'past', fn ($q) => $q->whereDate('talk_date', '<', today())->orderByDesc('talk_date'))
            ->paginate(30)->withQueryString()->through(fn ($t) => self::present($t));
        $title = self::TITLES[$category] ?? 'Talks';
        if ($disc) {
            $title .= ' · '.$disc->name;
        }

        return Inertia::render('Site/Talks', [
            'title' => $title, 'talks' => $talks, 'when' => $when,
            'seo' => Seo::make($title, "$title at the Harish-Chandra Research Institute.", null,
                $talks->getCollection()->take(10)->map(fn ($t) => ['@type' => 'Event', 'name' => $t['title'], 'startDate' => $t['date'], 'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                    'location' => ['@type' => 'Place', 'name' => $t['venue'] ?: 'Harish-Chandra Research Institute', 'address' => 'Chhatnag Road, Jhunsi, Prayagraj 211019, India'],
                    'performer' => ['@type' => 'Person', 'name' => $t['speaker']], 'organizer' => ['@id' => rtrim(config('app.url'), '/').'/#org']])->values()->all(),
                [['label' => 'Home', 'url' => '/'], ['label' => $title]]),
        ]);
    }

    public static function present(Talk $t): array
    {
        return ['id' => $t->id, 'title' => $t->title, 'speaker' => $t->speaker, 'affiliation' => $t->affiliation?->name, 'date' => $t->talk_date?->toDateString(),
            'time' => $t->talk_time, 'venue' => $t->venue, 'category' => $t->category, 'discipline' => $t->discipline?->name, 'abstract' => MediaRenderer::html($t->abstract),
            'image' => MediaRenderer::one($t->image_media_id)];
    }
}
