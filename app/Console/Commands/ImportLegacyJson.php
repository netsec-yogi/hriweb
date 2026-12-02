<?php

namespace App\Console\Commands;

use App\Enums\ContentStatus;
use App\Models\Designation;
use App\Models\Discipline;
use App\Models\Meeting;
use App\Models\NewsItem;
use App\Models\Person;
use App\Models\PersonPosition;
use App\Models\Publication;
use App\Models\Talk;
use App\Models\Tender;
use App\Services\AuditLogger;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Imports the snapshot produced by tools/scrape_live_site.py (the public HRI website) when no legacy
 * database dump is available. Idempotent: re-running updates records in place.
 * Residential telephone numbers are never present in the snapshot and are never stored.
 */
class ImportLegacyJson extends Command
{
    protected $signature = 'hri:import-legacy-json {dir : Directory containing data.json and photos/} {--dry-run : Parse and report without writing}';

    protected $description = 'Import people, profiles, publications, alumni, news, awards, events and lectures scraped from the live legacy website';

    private array $stats = [];

    private array $disc = [];

    public function handle(AuditLogger $audit): int
    {
        ini_set('memory_limit', '512M'); // GD decodes full-resolution legacy photos (some are camera originals)
        $dir = rtrim($this->argument('dir'), '/');
        $file = "$dir/data.json";
        if (! is_file($file)) {
            $this->error("$file not found. Run: python3 -I tools/scrape_live_site.py $dir");

            return self::FAILURE;
        }
        $data = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
        $this->disc = Discipline::pluck('id', 'slug')->all();
        if (count($this->disc) < 3) {
            $this->error('Reference data missing: run php artisan db:seed --class=ReferenceDataSeeder first.');

            return self::FAILURE;
        }

        DB::beginTransaction();
        try {
            $this->people($data, $dir);
            $this->directoryOnly($data);
            $this->alumni($data['alumni'] ?? []);
            $this->news($data['news'] ?? [], false, 'news');
            // The live /archives/?news ignores its query string and repeats current news: import only items not already current.
            $current = collect($data['news'] ?? [])->pluck('title')->all();
            $this->news(array_values(array_filter($data['news_archive'] ?? [], fn ($n) => ! in_array($n['title'], $current, true))), true, 'news');
            $this->news($data['awards'] ?? [], false, 'award');
            $this->meetings($data['meetings'] ?? []);
            $this->lectures($data['felicitation'] ?? []);
            $this->tenders($data['tenders'] ?? [], false);
            $this->tenders($data['tenders_archive'] ?? [], true);
            if ($this->option('dry-run')) {
                DB::rollBack();
                $this->warn('Dry run: nothing written.');
            } else {
                DB::commit();
                $audit->log('import.legacy_json', null, null, ['source' => $data['source'] ?? null, 'fetched_at' => $data['fetched_at'] ?? null, 'stats' => $this->stats]);
            }
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        $this->table(['Entity', 'Rows'], collect($this->stats)->map(fn ($n, $k) => [$k, $n])->values()->all());
        if (! empty($data['errors'])) {
            $this->warn(count($data['errors']).' page(s) could not be fetched during the crawl; see data.json "errors".');
        }

        return self::SUCCESS;
    }

    private function count(string $k, int $n = 1): void
    {
        $this->stats[$k] = ($this->stats[$k] ?? 0) + $n;
    }

    /** Current members from the people listings, enriched with their profile page and directory row. */
    private function people(array $data, string $dir): void
    {
        $tele = collect($data['tele'] ?? [])->filter(fn ($r) => $r['slug'])->keyBy('slug');
        $seen = [];
        foreach ($data['people'] ?? [] as $discipline => $groups) {
            foreach ($groups as $group => $items) {
                foreach ($items as $rank => $it) {
                    $profile = $data['profiles']["$discipline/{$it['slug']}"] ?? [];
                    $t = $tele->get($it['slug'], []);
                    $designationName = $profile['designation'] ?? $t['designation'] ?? trim(Str::before((string) $it['dept'], ','))
                        ?: Designation::GROUPS[$group];
                    $person = $this->person($it['slug'], $it['name'], [
                        'email' => $profile['email'] ?? $it['email'] ?? $t['email'] ?? null,
                        'phone_office' => $this->phone($profile['phone_office'] ?? $it['phone_office'] ?? $t['phone_office'] ?? null),
                        'room_no' => Str::limit($profile['room'] ?? $it['room'] ?? $t['room'] ?? '', 32, '') ?: null,
                        'personal_site' => $this->url($profile['url'] ?? $it['url'] ?? null),
                        'research_area' => $profile['research_area'] ?? null,
                        'photo_path' => $this->photo($dir, $it),
                    ]);
                    $this->position($person, $discipline, $designationName, $group, $rank, true);
                    if (! isset($seen[$person->id])) {
                        $seen[$person->id] = true;
                        $this->count('people');
                        $this->publications($person, $profile['publications'] ?? [], $discipline);
                    }
                }
            }
        }
    }

    /** Directory rows (chiefly administrative/technical staff) that have no people listing on the old site. */
    private function directoryOnly(array $data): void
    {
        $map = ['Faculty' => 'fac', 'Visiting Faculty' => 'visit-fac', 'Postdoctoral Fellow' => 'pdf', 'Graduate Students' => 'grad-stu'];
        foreach ($data['tele'] ?? [] as $r) {
            if (! $r['slug'] || ! isset($this->disc[$r['section']]) || Person::where('slug', $r['slug'])->exists()) {
                continue;
            }
            $group = $map[$r['category']] ?? 'staff';
            $person = $this->person($r['slug'], $r['name'], [
                'email' => $r['email'], 'phone_office' => $this->phone($r['phone_office']), 'room_no' => Str::limit((string) $r['room'], 32, '') ?: null,
            ]);
            $this->position($person, $r['section'], $r['designation'] ?: 'Staff', $group, 500, true);
            $this->count('directory-only people');
        }
    }

    private function alumni(array $alumni): void
    {
        $designation = Designation::firstOrCreate(['name' => 'Alumni', 'group' => null], ['rank' => 900]);
        foreach ($alumni as $discipline => $rows) {
            foreach ($rows as $r) {
                $name = trim(preg_replace('/\s+/', ' ', $r['name']));
                if ($name === '' || ! isset($this->disc[$discipline])) {
                    continue;
                }
                $slug = 'alumni-'.Str::limit(Str::slug($name), 100, '');
                $person = $this->person($slug, $name, []);
                [$start, $end] = array_pad(array_map(fn ($y) => preg_match('/^\d{4}$/', trim($y)) ? trim($y).'-01-01' : null,
                    explode('-', (string) $r['duration'], 2)), 2, null);
                PersonPosition::updateOrCreate(
                    ['person_id' => $person->id, 'discipline_id' => $this->disc[$discipline], 'designation_id' => $designation->id],
                    ['is_current' => false, 'start_date' => $start, 'end_date' => $end],
                );
                $this->count('alumni');
            }
        }
    }

    private function person(string $slug, string $name, array $attrs): Person
    {
        $parts = preg_split('/\s+/', trim($name));
        $prefix = in_array(strtolower($parts[0] ?? ''), ['md.', 'dr.', 'prof.', 'mr.', 'ms.', 'mrs.'], true) && count($parts) > 2 ? array_shift($parts).' ' : '';
        $last = count($parts) > 1 ? array_pop($parts) : null;
        $first = $prefix.array_shift($parts);
        $attrs = array_filter($attrs, fn ($v) => $v !== null && $v !== '');

        return Person::updateOrCreate(['slug' => Str::limit($slug, 120, '')], [
            'first_name' => $first, 'middle_name' => $parts ? implode(' ', $parts) : null, 'last_name' => $last, 'is_public' => true, ...$attrs,
        ]);
    }

    private function position(Person $person, string $discipline, string $designationName, string $group, int $rank, bool $current): void
    {
        $designation = Designation::firstOrCreate(['name' => Str::limit($designationName, 120, ''), 'group' => $group], ['rank' => $this->rankFor($designationName, $group)]);
        PersonPosition::updateOrCreate(
            ['person_id' => $person->id, 'discipline_id' => $this->disc[$discipline], 'designation_id' => $designation->id],
            ['is_current' => $current],
        );
    }

    /** Keeps the legacy ordering: Director, Professors, Associate Professors, Readers, Fellows, then the rest. */
    private function rankFor(string $name, string $group): int
    {
        $n = strtolower($name);
        $base = ['fac' => 0, 'adjunct-fac' => 50, 'visit-fac' => 60, 'pdf' => 70, 'grad-stu' => 80, 'msc-stu' => 90, 'staff' => 100][$group] ?? 200;

        return $base + match (true) {
            str_contains($n, 'director') => 1, str_contains($n, 'registrar') => 2, str_starts_with($n, 'senior professor') => 5,
            str_starts_with($n, 'professor') => 10, str_starts_with($n, 'associate professor') => 20, str_starts_with($n, 'reader') => 30,
            str_starts_with($n, 'fellow') => 35, str_contains($n, 'assistant professor') => 40, str_starts_with($n, 'srf') => 3, str_starts_with($n, 'jrf') => 4,
            default => 45,
        };
    }

    private function publications(Person $person, array $pubs, string $discipline): void
    {
        foreach ($pubs as $p) {
            if (trim((string) $p['title']) === '') {
                continue;
            }
            $pub = ($p['arxiv'] ? Publication::where('arxiv_id', $p['arxiv'])->first() : null)
                ?? Publication::where('title', $p['title'])->first() ?? new Publication;
            $pub->fill([
                'title' => $p['title'], 'other_authors' => $p['authors'], 'journal' => Str::limit((string) $p['journal'], 250, '') ?: null,
                'url' => $this->url($p['url']), 'arxiv_id' => $p['arxiv'], 'year' => $p['year'], 'discipline_id' => $this->disc[$discipline],
                'kind' => $p['to_appear'] ? 'to_appear' : ($p['journal'] ? 'published' : 'preprint'),
            ])->save();
            $person->publications()->syncWithoutDetaching([$pub->id => ['is_top5' => true]]);
            $this->count('publications');
        }
    }

    private function news(array $items, bool $archived, string $kind): void
    {
        foreach (array_reverse($items) as $i => $n) {
            $title = Str::limit(trim((string) $n['title']), 250, '');
            if ($title === '') {
                continue;
            }
            $links = array_values(array_filter($n['links'] ?? [], fn ($l) => preg_match('#^(https?:)?//|^/#', $l)));
            $date = $this->date($n['date'] ?? null);
            $slug = Str::limit(Str::slug($title), 80, '').'-'.substr(md5($kind.$title), 0, 6);
            $item = NewsItem::firstOrNew(['slug' => $slug]);
            $item->fill(['title' => $title, 'body' => $n['body'] ? e($n['body']) : null, 'url' => $links[0] ?? null,
                'kind' => $kind, 'locale' => 'en', 'news_date' => $date, 'is_archived' => $archived]);
            $this->publish($item);
            $this->count($kind === 'award' ? 'awards' : ($archived ? 'news (archive)' : 'news'));
        }
    }

    private function meetings(array $byDiscipline): void
    {
        foreach ($byDiscipline as $discipline => $rows) {
            foreach ($rows as $r) {
                $start = $this->date($r['start']);
                $name = Str::limit($r['name'], 250, '');
                $m = Meeting::where('name', $name)->when($start, fn ($q) => $q->whereDate('start_date', $start), fn ($q) => $q->whereNull('start_date'))->first()
                    ?? new Meeting(['name' => $name, 'start_date' => $start]);
                $n = strtolower($r['name']);
                $m->fill(['url' => $this->url($r['url']), 'end_date' => $this->date($r['end']),
                    'kind' => match (true) {
                        str_contains($n, 'school') => 'school', str_contains($n, 'conference') => 'conference', str_contains($n, 'meet') => 'meeting', default => 'workshop'
                    }]);
                $this->publish($m);
                $m->disciplines()->syncWithoutDetaching([$this->disc[$discipline]]);
                $this->count('meetings');
            }
        }
    }

    private function lectures(array $rows): void
    {
        foreach ($rows as $r) {
            [$title, $date] = [Str::limit($r['title'], 250, ''), $this->date($r['date'])];
            $t = Talk::where('title', $title)->when($date, fn ($q) => $q->whereDate('talk_date', $date), fn ($q) => $q->whereNull('talk_date'))->first()
                ?? new Talk(['title' => $title, 'talk_date' => $date]);
            $t->fill(['category' => 'seminar', 'subgroup' => 'HRI Felicitation Lecture', 'speaker' => Str::limit($r['speaker'], 250, '')]);
            $this->publish($t);
            $this->count('felicitation lectures');
        }
    }

    /** Legacy tender rows: [S.No, description, due date, opening, extended opening]; links are kept as URLs, never fetched. */
    private function tenders(array $rows, bool $archived): void
    {
        foreach ($rows as $r) {
            $c = array_pad($r['cells'], 5, null);
            $desc = trim((string) $c[1]);
            if ($desc === '') {
                continue;
            }
            $due = $this->dateTimeText($c[2]);
            $ref = 'LEGACY-'.strtoupper(substr(md5($desc.'|'.$due), 0, 10));
            $t = Tender::firstOrNew(['reference_no' => $ref]);
            $t->fill(['description' => Str::limit($desc, 5000, ''), 'submission_deadline' => $due, 'opening_at' => $this->dateTimeText($c[3]),
                'extended_deadline' => $this->dateTimeText($c[4]), 'is_archived' => $archived, 'file_path' => $this->url($r['links'][0] ?? null)]);
            $this->publish($t);
            $this->count($archived ? 'tenders (archive)' : 'tenders');
        }
    }

    /** "17-11-2026 at 11:00:00" → "2026-11-17 11:00:00". */
    private function dateTimeText(?string $v): ?string
    {
        if (! preg_match('/(\d{1,2})[-\/.](\d{1,2})[-\/.](\d{4})(?:\D+(\d{1,2}):(\d{2}))?/', (string) $v, $m)) {
            return null;
        }

        return checkdate((int) $m[2], (int) $m[1], (int) $m[3])
            ? sprintf('%04d-%02d-%02d %02d:%02d:00', $m[3], $m[2], $m[1], $m[4] ?? 0, $m[5] ?? 0) : null;
    }

    /** Content that was live on the old site is imported as published. */
    private function publish($model): void
    {
        if (! $model->exists) {
            $model->status = ContentStatus::Published;
            $model->published_at = now();
        }
        $model->save();
    }

    private function photo(string $dir, array $it): ?string
    {
        if (empty($it['photo_file']) || ! is_file("$dir/{$it['photo_file']}") || str_contains($it['photo_file'], '..')) {
            return null;
        }
        $bytes = file_get_contents("$dir/{$it['photo_file']}");
        $info = @getimagesizefromstring($bytes);
        if (! $info || $info[0] * $info[1] > 40_000_000) {
            return null; // not a real image (never publish arbitrary bytes), or absurdly large
        }
        // Re-encode: strips EXIF (some legacy photos carry GPS coordinates) and caps size for page speed.
        $img = @imagecreatefromstring($bytes);
        if (! $img) {
            return null;
        }
        if (imagesx($img) > 480) {
            $scaled = imagescale($img, 480, -1, IMG_BICUBIC);
            imagedestroy($img);
            $img = $scaled;
        }
        ob_start();
        imagejpeg($img, null, 82);
        $bytes = (string) ob_get_clean();
        imagedestroy($img);
        $target = 'people/'.$it['discipline'].'/'.pathinfo($it['photo_file'], PATHINFO_FILENAME).'.jpg';
        if (! $this->option('dry-run')) {
            Storage::disk('public')->put($target, $bytes);
        }
        $this->count('photos');

        return '/storage/'.$target;
    }

    private function phone(?string $p): ?string
    {
        $p = trim((string) $p);
        if ($p === '') {
            return null;
        }

        return preg_match('/^\d{4}$/', $p) ? "+91-532-227 $p" : Str::limit($p, 60, ''); // 4-digit extensions → full DID
    }

    private function url(?string $u): ?string
    {
        $u = trim((string) $u);

        return preg_match('#^(https?://|/)[^\s<>"]+$#i', $u) ? Str::limit($u, 250, '') : null;
    }

    private function date(?string $v): ?string
    {
        $v = trim((string) $v);
        if ($v === '' || $v === '-') {
            return null;
        }
        foreach (['d-m-Y', 'd/m/Y', 'j-M-Y', 'j-F-Y', 'd M Y', 'j M Y'] as $f) {
            try {
                $d = Carbon::createFromFormat("!$f", $v);
                if ($d && $d->format($f) !== false && $d->year > 1950) {
                    return $d->toDateString();
                }
            } catch (Throwable) {
            }
        }
        try {
            return Carbon::parse($v)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }
}
