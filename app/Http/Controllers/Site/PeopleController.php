<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Designation;
use App\Models\Discipline;
use App\Models\Person;
use App\Support\MediaRenderer;
use App\Support\Seo;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

/** Legacy URLs: /people/{Discipline}/, /people/{Discipline}/{group}/, /people/{Discipline}/{profile}/ (and /hi/ variants). */
class PeopleController extends Controller
{
    public function discipline(string $discipline): Response
    {
        $disc = $this->disc($discipline);
        $groups = collect(Designation::GROUPS)->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'url' => "/people/{$disc->slug}/{$key}/",
            'count' => count(self::listing($disc->slug, $key))])->filter(fn ($g) => $g['count'] > 0)->values();

        return Inertia::render('Site/People/Discipline', [
            'discipline' => $disc->only('slug', 'name'), 'groups' => $groups,
            'seo' => Seo::make("People · {$disc->name}", "Faculty, postdoctoral fellows and students in {$disc->name} at HRI.", "/people/{$disc->slug}/", [],
                [['label' => 'Home', 'url' => '/'], ['label' => 'People'], ['label' => $disc->name]]),
        ]);
    }

    public function show(string $discipline, string $segment, ?string $lang = null): Response
    {
        $disc = $this->disc($discipline);
        if (array_key_exists($segment, Designation::GROUPS)) {
            $label = Designation::GROUPS[$segment];

            return Inertia::render('Site/People/Index', [
                'discipline' => $disc->only('slug', 'name'), 'group' => ['key' => $segment, 'label' => $label],
                'people' => self::listing($disc->slug, $segment),
                'groups' => collect(Designation::GROUPS)->map(fn ($l, $k) => ['label' => $l, 'url' => "/people/{$disc->slug}/{$k}/", 'current' => $k === $segment])->values(),
                'seo' => Seo::make("$label · {$disc->name}", "$label in {$disc->name} at the Harish-Chandra Research Institute.", "/people/{$disc->slug}/{$segment}/", [],
                    [['label' => 'Home', 'url' => '/'], ['label' => $disc->name, 'url' => "/people/{$disc->slug}/"], ['label' => $label]]),
            ]);
        }

        return $this->profile($disc, $segment);
    }

    private function profile(Discipline $disc, string $slug): Response
    {
        $person = Person::public()->where('slug', $slug)->with(['currentPositions.designation', 'currentPositions.discipline'])->firstOrFail();
        $pubs = $person->publications()->limit(500)->get(['publications.id', 'title', 'journal', 'year', 'url', 'arxiv_id', 'doi', 'kind', 'other_authors']);
        $position = $person->currentPositions->first();
        $url = "/people/{$disc->slug}/{$person->slug}/";

        return Inertia::render('Site/People/Show', [
            'person' => [
                'name' => $person->full_name, 'email' => $person->email ? str_replace(['@', '.'], [' [at] ', ' [dot] '], $person->email) : null,
                'phone' => $person->phone_office, 'room' => $person->room_no, 'website' => $person->personal_site, 'orcid' => $person->orcid,
                'photo' => MediaRenderer::one($person->photo_media_id ?? $person->photo_path, $person->photo_media_id ? null : "Photograph of {$person->full_name}"), 'research' => $person->research_area, 'interests' => $person->interest_area,
                'biography' => MediaRenderer::html($person->biography), // sanitised on save
                'positions' => $person->currentPositions->map(fn ($p) => ['title' => $p->designation->name, 'discipline' => $p->discipline->name, 'group' => $p->subgroup])->all(),
            ],
            'top' => $pubs->where('pivot.is_top5', true)->values(),
            // Full list only when it adds something beyond the selected (top-5) publications.
            'publications' => $pubs->contains(fn ($p) => ! $p->pivot->is_top5) ? $pubs->groupBy('year')->sortKeysDesc()->map(fn ($g) => $g->values()) : (object) [],
            'discipline' => $disc->only('slug', 'name'),
            'seo' => Seo::make($person->full_name, $person->research_area ?: (($position?->designation->name ?? 'Member').", {$disc->name}, HRI"), $url,
                [array_filter(['@type' => 'Person', 'name' => $person->full_name, 'jobTitle' => $position?->designation->name, 'url' => rtrim(config('app.url'), '/').$url,
                    'worksFor' => ['@id' => rtrim(config('app.url'), '/').'/#org'], 'knowsAbout' => $person->research_area, 'sameAs' => array_values(array_filter([$person->personal_site, $person->orcid ? 'https://orcid.org/'.$person->orcid : null]))])],
                [['label' => 'Home', 'url' => '/'], ['label' => $disc->name, 'url' => "/people/{$disc->slug}/"], ['label' => $person->full_name]], image: MediaRenderer::absolute($person->photo_media_id ?? $person->photo_path)),
        ]);
    }

    /** Legacy /academics/{discipline}/alumni/: past faculty, postdocs and students (non-current positions). */
    public function alumni(string $discipline): Response
    {
        $disc = Discipline::whereRaw('lower(slug) = ?', [strtolower($discipline)])->firstOrFail();
        $rows = Person::public()->join('person_positions as pp', 'pp.person_id', '=', 'people.id')->join('designations as d', 'd.id', '=', 'pp.designation_id')
            ->where('pp.discipline_id', $disc->id)->where('pp.is_current', false)
            ->orderBy('d.rank')->orderByDesc('pp.end_date')->orderBy('people.last_name')
            ->get(['people.first_name', 'people.middle_name', 'people.last_name', 'd.name as designation', 'd.group', 'pp.start_date', 'pp.end_date'])
            ->map(fn ($p) => ['name' => $p->full_name, 'designation' => $p->designation, 'group' => Designation::GROUPS[$p->group] ?? ($p->designation ?: 'Other'),
                'period' => trim(substr((string) $p->start_date, 0, 4).'–'.substr((string) $p->end_date, 0, 4), '–')])
            ->groupBy('group');

        return Inertia::render('Site/People/Alumni', ['discipline' => $disc->only('slug', 'name'), 'groups' => $rows,
            'seo' => Seo::make("Alumni & Past Members · {$disc->name}", "Former faculty, postdoctoral fellows and students of HRI {$disc->name}.", null, [],
                [['label' => 'Home', 'url' => '/'], ['label' => $disc->name, 'url' => "/people/{$disc->slug}/"], ['label' => 'Alumni']])]);
    }

    /** People in a discipline/designation group, ordered by designation rank then surname. */
    public static function listing(string $discipline, string $group): array
    {
        return Cache::remember("people:$discipline:$group:v".MediaRenderer::cacheVersion(), 600, fn () => Person::public()
            ->join('person_positions as pp', 'pp.person_id', '=', 'people.id')
            ->join('designations as d', 'd.id', '=', 'pp.designation_id')
            ->join('disciplines as disc', 'disc.id', '=', 'pp.discipline_id')
            ->where('disc.slug', $discipline)->where('d.group', $group)->where('pp.is_current', true)
            ->orderBy('d.rank')->orderBy('people.last_name')->orderBy('people.first_name')
            ->get(['people.slug', 'people.first_name', 'people.middle_name', 'people.last_name', 'people.photo_path', 'people.photo_media_id', 'people.research_area', 'people.room_no', 'people.phone_office', 'd.name as designation', 'pp.subgroup'])
            ->unique('slug')->tap(fn ($c) => MediaRenderer::load($c->pluck('photo_media_id')))->map(fn ($p) => [
                'name' => $p->full_name, 'url' => "/people/$discipline/{$p->slug}/", 'photo' => MediaRenderer::one($p->photo_media_id ?? $p->photo_path, $p->photo_media_id ? null : "Photograph of {$p->full_name}"), 'designation' => $p->designation,
                'research' => $p->research_area ? mb_strimwidth($p->research_area, 0, 160, '…') : null, 'group' => $p->subgroup, 'room' => $p->room_no, 'phone' => $p->phone_office,
            ])->values()->all());
    }

    private function disc(string $slug): Discipline
    {
        return Discipline::where('slug', $slug)->firstOrFail();
    }
}
