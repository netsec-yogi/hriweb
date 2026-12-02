<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Discipline;
use App\Models\Publication;
use App\Support\Seo;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PublicationController extends Controller
{
    public function index(Request $request, string $discipline): Response
    {
        $disc = Discipline::whereRaw('lower(slug) = ?', [strtolower($discipline)])->firstOrFail();
        $year = $request->integer('year') ?: null;
        $kind = array_key_exists((string) $request->query('kind'), Publication::KINDS) ? $request->query('kind') : null;
        $q = trim((string) $request->query('q'));

        $pubs = Publication::where('discipline_id', $disc->id)->with('people:id,slug,first_name,middle_name,last_name')
            ->when($year, fn ($w) => $w->where('year', $year))->when($kind, fn ($w) => $w->where('kind', $kind))
            ->when($q, fn ($w) => $w->where(fn ($x) => $x->where('title', 'like', '%'.addcslashes($q, '%_').'%')->orWhere('other_authors', 'like', '%'.addcslashes($q, '%_').'%')))
            ->orderByDesc('year')->orderBy('id')->paginate(50)->withQueryString()
            ->through(fn ($p) => ['id' => $p->id, 'title' => $p->title, 'journal' => $p->journal, 'year' => $p->year, 'url' => $p->url, 'arxiv' => $p->arxiv_id, 'doi' => $p->doi,
                'kind' => Publication::KINDS[$p->kind] ?? $p->kind, 'others' => $p->other_authors,
                'authors' => $p->people->map(fn ($a) => ['name' => $a->full_name, 'url' => "/people/{$disc->slug}/{$a->slug}/"])]);

        $path = '/academics/'.strtolower($disc->slug).'/publications/';

        return Inertia::render('Site/Publications', [
            'discipline' => $disc->only('slug', 'name'), 'publications' => $pubs,
            'years' => Publication::where('discipline_id', $disc->id)->whereNotNull('year')->distinct()->orderByDesc('year')->pluck('year'),
            'kinds' => Publication::KINDS, 'filters' => ['year' => $year, 'kind' => $kind, 'q' => $q],
            'seo' => Seo::make("Publications · {$disc->name}", "Research papers and preprints by members of HRI's {$disc->name} group.", $path, [],
                [['label' => 'Home', 'url' => '/'], ['label' => $disc->name, 'url' => '/academics/'.strtolower($disc->slug).'/research/'], ['label' => 'Publications']]),
        ]);
    }
}
