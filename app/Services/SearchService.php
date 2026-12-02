<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Meeting;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Person;
use App\Models\Publication;
use App\Models\Talk;
use Illuminate\Database\Eloquent\Builder;

/**
 * Institution-wide search across people, pages, publications, talks, events, news and documents.
 * Uses MySQL FULLTEXT (natural language) when available; falls back to tokenised LIKE elsewhere.
 * Swap for Laravel Scout + Meilisearch later without changing callers.
 */
class SearchService
{
    public const TYPES = ['people' => 'People', 'pages' => 'Pages', 'publications' => 'Publications', 'talks' => 'Seminars & talks', 'meetings' => 'Events', 'news' => 'News', 'documents' => 'Documents'];

    public function search(string $q, ?string $type = null, int $per = 8): array
    {
        $q = trim(mb_substr($q, 0, 120));
        if (mb_strlen($q) < 2) {
            return [];
        }
        $out = [];
        foreach (array_keys(self::TYPES) as $t) {
            if ($type && $type !== $t) {
                continue;
            }
            $limit = $type ? 50 : $per;
            $out[$t] = match ($t) {
                'people' => $this->match(Person::public()->with('currentPositions.discipline', 'currentPositions.designation'), ['first_name', 'last_name', 'research_area', 'slug'], $q)->limit($limit)->get()
                    ->map(fn ($p) => ['title' => $p->full_name, 'url' => '/people/'.($p->currentPositions->first()?->discipline->slug ?? 'Physics').'/'.$p->slug.'/',
                        'meta' => $p->currentPositions->first()?->designation->name, 'snippet' => $p->research_area]),
                'pages' => $this->match(Page::live(), ['title', 'summary'], $q)->limit($limit)->get(['title', 'path', 'summary'])
                    ->map(fn ($p) => ['title' => $p->title, 'url' => $p->path, 'meta' => $p->path, 'snippet' => $p->summary]),
                'publications' => $this->match(Publication::query(), ['title', 'other_authors', 'journal', 'arxiv_id'], $q)->orderByDesc('year')->limit($limit)->get()
                    ->map(fn ($p) => ['title' => $p->title, 'url' => $p->url ?: ($p->arxiv_id ? 'https://arxiv.org/abs/'.$p->arxiv_id : null), 'meta' => trim($p->journal.' '.$p->year), 'snippet' => $p->other_authors]),
                'talks' => $this->match(Talk::live(), ['title', 'speaker'], $q)->orderByDesc('talk_date')->limit($limit)->get()
                    ->map(fn ($t) => ['title' => $t->title, 'url' => Talk::CATEGORIES[$t->category] ?? '/seminars/', 'meta' => $t->speaker.' · '.$t->talk_date?->format('j M Y'), 'snippet' => null]),
                'meetings' => $this->match(Meeting::live(), ['name', 'description'], $q)->orderByDesc('start_date')->limit($limit)->get()
                    ->map(fn ($m) => ['title' => $m->name, 'url' => $m->url ?: '/events/', 'meta' => $m->start_date?->format('j M Y'), 'snippet' => null]),
                'news' => $this->match(NewsItem::live(), ['title', 'body'], $q)->orderByDesc('news_date')->limit($limit)->get()
                    ->map(fn ($n) => ['title' => $n->title, 'url' => $n->url ?: '/news/'.$n->slug, 'meta' => $n->news_date?->format('j M Y'), 'snippet' => null]),
                'documents' => $this->match(Document::where('is_public', true), ['title', 'category'], $q)->latest()->limit($limit)->get()
                    ->map(fn ($d) => ['title' => $d->title, 'url' => $d->url(), 'meta' => strtoupper(pathinfo($d->path, PATHINFO_EXTENSION)), 'snippet' => null]),
            };
            $out[$t] = $out[$t]->filter(fn ($r) => $r['url'])->values()->all();
        }

        return array_filter($out);
    }

    /** Every token must appear in at least one of the columns (AND of ORs). */
    private function match(Builder $q, array $cols, string $term): Builder
    {
        $tokens = array_slice(array_filter(preg_split('/\s+/u', $term)), 0, 6);
        foreach ($tokens as $tok) {
            $like = '%'.addcslashes($tok, '%_\\').'%';
            $q->where(function (Builder $w) use ($cols, $like) {
                foreach ($cols as $c) {
                    $w->orWhere($w->getModel()->qualifyColumn($c), 'like', $like);
                }
            });
        }

        return $q;
    }
}
