<?php

namespace App\Console\Commands;

use App\Enums\ContentStatus;
use App\Models;
use App\Services\HtmlSanitizer;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

/**
 * Idempotent import from the legacy MySQL database (read-only connection "legacy").
 * Records are matched on legacy_id, so the command can be re-run during the parallel-run period.
 */
class ImportLegacyDatabase extends Command
{
    protected $signature = 'hri:import-legacy-db {--check : Only compare the legacy schema with the expected columns} {--dry-run : Run inside a transaction and roll back}';

    protected $description = 'Import people, publications, talks, meetings, news and tenders from the legacy HRI database';

    private array $q;

    private array $stats = [];

    public function handle(HtmlSanitizer $sanitizer): int
    {
        $this->q = require database_path('legacy/queries.php');
        $legacy = DB::connection('legacy');

        if ($this->option('check')) {
            return $this->check($legacy);
        }

        DB::beginTransaction();
        try {
            $disc = $this->disciplines($legacy);
            $desig = $this->designations($legacy);
            $aff = $this->upsert($legacy, 'affiliations', Models\Affiliation::class, fn ($r) => (array) $r);
            $people = $this->people($legacy);
            $this->positions($legacy, $people, $disc, $desig, $aff);
            $this->publications($legacy, $people, $disc);
            $this->news($legacy, $sanitizer);
            $this->tenders($legacy, $sanitizer);
            $this->meetings($legacy, $disc, $sanitizer);
            $this->talks($legacy, $disc, $aff);
        } catch (Throwable $e) {
            DB::rollBack();
            $this->error('Import failed and was rolled back: '.$e->getMessage().' @ '.basename($e->getFile()).':'.$e->getLine());

            return self::FAILURE;
        }

        $this->option('dry-run') ? DB::rollBack() : DB::commit();
        $this->table(['Entity', 'Read', 'Written'], collect($this->stats)->map(fn ($s, $k) => [$k, $s[0], $s[1]])->values());
        $this->info($this->option('dry-run') ? 'Dry run complete. Nothing was saved.' : 'Import committed.');
        cache()->flush();

        return self::SUCCESS;
    }

    private function check($legacy): int
    {
        $ok = true;
        foreach ($this->q['expected'] as $table => $cols) {
            try {
                $actual = collect($legacy->select("SHOW COLUMNS FROM `$table`"))->pluck('Field')->all();
            } catch (Throwable) {
                $this->error("✗ table $table not found");
                $ok = false;

                continue;
            }
            $missing = array_diff($cols, $actual);
            $missing ? $this->error("✗ $table missing: ".implode(', ', $missing).'  (has: '.implode(', ', $actual).')') : $this->info("✓ $table");
            $ok = $ok && ! $missing;
        }
        $this->line($ok ? 'Schema matches. Safe to import.' : 'Adjust database/legacy/queries.php before importing.');

        return $ok ? self::SUCCESS : self::FAILURE;
    }

    private function disciplines($legacy): array
    {
        $map = [];
        foreach ($legacy->select($this->q['disciplines']) as $r) {
            $slug = match (true) {
                str_contains(strtolower($r->name), 'math') => 'Mathematics',
                str_contains(strtolower($r->name), 'phys') => 'Physics',
                default => Str::studly($r->name),
            };
            $d = Models\Discipline::updateOrCreate(['slug' => $slug], ['legacy_id' => $r->legacy_id, 'name' => $slug === 'Administration' ? 'Administration' : $r->name, 'name_hi' => $r->name_hi]);
            $map[$r->legacy_id] = $d->id;
        }
        $this->stats['disciplines'] = [count($map), count($map)];

        return $map;
    }

    private function designations($legacy): array
    {
        $map = [];
        foreach ($legacy->select($this->q['designations']) as $r) {
            $n = strtolower($r->name);
            $group = match (true) {
                str_contains($n, 'adjunct') => 'adjunct-fac',
                str_contains($n, 'visiting') => 'visit-fac',
                str_contains($n, 'post') || str_contains($n, 'pdf') || str_contains($n, 'doctoral fellow') => 'pdf',
                str_contains($n, 'm.sc') || str_contains($n, 'msc') => 'msc-stu',
                str_contains($n, 'student') || str_contains($n, 'scholar') || str_contains($n, 'srf') || str_contains($n, 'jrf') => 'grad-stu',
                str_contains($n, 'professor') || str_contains($n, 'director') || str_contains($n, 'reader') || str_contains($n, 'faculty') || str_contains($n, 'fellow') => 'fac',
                default => 'staff',
            };
            $d = Models\Designation::updateOrCreate(['legacy_id' => $r->legacy_id], ['name' => $r->name, 'name_hi' => $r->name_hi, 'group' => $group, 'rank' => (int) ($r->rank ?? 100)]);
            $map[$r->legacy_id] = $d->id;
        }
        $this->stats['designations'] = [count($map), count($map)];

        return $map;
    }

    private function people($legacy): array
    {
        $map = [];
        $seen = [];
        foreach ($legacy->select($this->q['people']) as $r) {
            // Legacy profile URL = local part of the e-mail address (see people/*/.htaccess).
            $slug = $r->email ? Str::before(trim($r->email), '@') : Str::slug(trim("{$r->first_name} {$r->last_name}"), '_');
            $slug = preg_replace('/[^A-Za-z0-9_\-.]/', '', $slug) ?: 'person-'.$r->legacy_id;
            if (isset($seen[$slug])) {
                $slug .= '-'.$r->legacy_id;
            }
            $seen[$slug] = true;
            $p = Models\Person::updateOrCreate(['legacy_id' => $r->legacy_id], [
                'slug' => $slug, 'first_name' => trim((string) $r->first_name) ?: '—', 'middle_name' => $r->middle_name ?: null, 'last_name' => $r->last_name ?: null,
                'first_name_hi' => $r->first_name_hi ?: null, 'middle_name_hi' => $r->middle_name_hi ?: null, 'last_name_hi' => $r->last_name_hi ?: null,
                'gender' => $r->gender ?: null, 'email' => $r->email ?: null, 'email2' => $r->email2 ?: null, 'phone_office' => $r->phone_office ?: null,
                'phone_office2' => $r->phone_office2 ?: null, 'room_no' => $r->room_no ?: null,
                'personal_site' => filter_var($r->personal_site, FILTER_VALIDATE_URL) ? $r->personal_site : null,
                'research_area' => $r->research_area ? strip_tags($r->research_area) : null, 'interest_area' => $r->interest_area ? strip_tags($r->interest_area) : null,
                'photo_path' => is_file(config('hri.legacy_assets_path').'/people/images/'.$slug.'.jpg') ? "/people/images/$slug.jpg" : null,
            ]);
            $map[$r->legacy_id] = $p->id;
        }
        $this->stats['people'] = [count($map), count($map)];

        return $map;
    }

    private function positions($legacy, array $people, array $disc, array $desig, array $aff): void
    {
        $rows = $legacy->select($this->q['positions']);
        $n = 0;
        Models\PersonPosition::whereIn('person_id', array_values($people))->delete(); // positions are derived data: rebuild
        foreach ($rows as $r) {
            if (! isset($people[$r->people_id], $disc[$r->discipline_id], $desig[$r->designation_id])) {
                continue;
            }
            $current = in_array(strtolower((string) $r->current_status), ['yes', 'current', '1', 'y'], true);
            Models\PersonPosition::create([
                'person_id' => $people[$r->people_id], 'discipline_id' => $disc[$r->discipline_id], 'designation_id' => $desig[$r->designation_id],
                'subgroup' => $r->subgroup ? (string) $r->subgroup : null, 'affiliation_id' => $aff[$r->affiliation_id] ?? null,
                'start_date' => $this->date($r->start_date) ?? ($r->start_year ? "{$r->start_year}-01-01" : null),
                'end_date' => $this->date($r->end_date) ?? ($r->till_year ? "{$r->till_year}-12-31" : null), 'is_current' => $current,
            ]);
            $n++;
        }
        $this->stats['positions'] = [count($rows), $n];
    }

    private function publications($legacy, array $people, array $disc): void
    {
        $map = [];
        foreach ($legacy->select($this->q['publications']) as $r) {
            $kind = match (true) {
                str_contains(strtolower((string) $r->nat_intl), 'conference') => 'conference_proceedings',
                strtolower((string) $r->preprint_pub) === 'to appear' => 'to_appear',
                strtolower((string) $r->preprint_pub) === 'preprint' => 'preprint',
                default => 'published',
            };
            $p = Models\Publication::updateOrCreate(['legacy_id' => $r->legacy_id], [
                'title' => trim(strip_tags(html_entity_decode((string) $r->title))), 'journal' => $r->journal ?: null,
                'url' => filter_var($r->url, FILTER_VALIDATE_URL) ? $r->url : null, 'arxiv_id' => $r->arxiv_id ?: null, 'kind' => $kind,
                'year' => (int) $r->year ?: null,
            ]);
            $map[$r->legacy_id] = $p;
        }
        $links = 0;
        foreach ($legacy->select($this->q['publication_authors']) as $r) {
            $pub = $map[$r->publication_id] ?? null;
            if (! $pub) {
                continue;
            }
            if ($r->author_others && ! $pub->other_authors) {
                $pub->other_authors = $r->author_others;
            }
            if (! $pub->discipline_id && isset($disc[$r->discipline_id])) {
                $pub->discipline_id = $disc[$r->discipline_id];
            }
            $pub->isDirty() && $pub->save();
            if (isset($people[$r->author_hri]) && strtolower((string) $r->author_belong_hri) === 'yes') {
                $pub->people()->syncWithoutDetaching([$people[$r->author_hri] => ['is_top5' => strtolower((string) $r->top5) === 'yes']]);
                $links++;
            }
        }
        $this->stats['publications'] = [count($map), count($map)];
        $this->stats['publication authors'] = [$links, $links];
    }

    private function news($legacy, HtmlSanitizer $s): void
    {
        $n = 0;
        foreach ($legacy->select($this->q['news']) as $r) {
            $item = Models\NewsItem::firstOrNew(['legacy_id' => $r->legacy_id]);
            $item->fill([
                'title' => Str::limit(trim(strip_tags(html_entity_decode((string) $r->title))), 250, '…') ?: 'News', 'locale' => 'en',
                'body' => $s->clean(trim($r->news_content.' '.$r->news_content2)) ?: null, 'url' => filter_var($r->url, FILTER_VALIDATE_URL) ? $r->url : null,
                'kind' => str_contains(strtolower((string) $r->awards_other), 'award') ? 'award' : 'news',
                'news_date' => $this->date($r->news_date), 'is_archived' => strtolower((string) $r->current_archive) === 'archive',
            ]);
            $this->published($item);
            $n++;
        }
        $this->stats['news'] = [$n, $n];
    }

    private function tenders($legacy, HtmlSanitizer $s): void
    {
        $n = 0;
        foreach ($legacy->select($this->q['tenders']) as $r) {
            $t = Models\Tender::firstOrNew(['legacy_id' => $r->legacy_id]);
            $t->fill([
                'reference_no' => $r->ref_no ?: 'HRI/'.$r->legacy_id, 'category' => $r->tender_category ?: null, 'description' => $s->clean($r->tender_content) ?: '—',
                'file_path' => $r->file_path ? '/'.ltrim($r->file_path, '/') : null,
                'submission_deadline' => $this->dateTime($r->tender_sub_date, $r->tender_sub_time), 'opening_at' => $this->dateTime($r->tender_open_date, $r->tender_open_time),
                'extended_deadline' => $this->dateTime($r->tender_ext_sub_date, $r->tender_ext_sub_time), 'is_archived' => strtolower((string) $r->current_archive) === 'archive',
            ]);
            $this->published($t, strtolower((string) $r->visibility) !== 'no');
            $n++;
        }
        $this->stats['tenders'] = [$n, $n];
    }

    private function meetings($legacy, array $disc, HtmlSanitizer $s): void
    {
        $map = [];
        foreach ($legacy->select($this->q['meetings']) as $r) {
            $kind = collect(['school', 'workshop', 'conference'])->first(fn ($k) => str_contains(strtolower((string) $r->kind), $k)) ?? 'meeting';
            $m = Models\Meeting::firstOrNew(['legacy_id' => $r->legacy_id]);
            $m->fill(['name' => $r->name, 'name_hi' => $r->name_hi ?: null, 'kind' => $kind,
                'scope' => in_array(strtolower((string) $r->scope), ['national', 'international'], true) ? strtolower($r->scope) : null,
                'description' => $s->clean($r->description) ?: null, 'url' => filter_var($r->url, FILTER_VALIDATE_URL) ? $r->url : null,
                'start_date' => $this->date($r->start_date), 'end_date' => $this->date($r->end_date)]);
            $this->published($m);
            $map[$r->legacy_id] = $m->id;
        }
        try {
            foreach ($legacy->select($this->q['meeting_disciplines']) as $r) {
                if (isset($map[$r->meeting_id], $disc[$r->discipline_id])) {
                    Models\Meeting::find($map[$r->meeting_id])->disciplines()->syncWithoutDetaching([$disc[$r->discipline_id]]);
                }
            }
        } catch (Throwable $e) {
            $this->warn('Meeting/discipline links skipped: '.$e->getMessage());
        }
        $this->stats['meetings'] = [count($map), count($map)];
    }

    private function talks($legacy, array $disc, array $aff): void
    {
        $n = 0;
        foreach ($legacy->select($this->q['talks']) as $r) {
            $t = Models\Talk::firstOrNew(['legacy_id' => $r->legacy_id]);
            $t->fill(['title' => Str::limit(strip_tags(html_entity_decode((string) $r->title)), 250, '…') ?: 'Talk', 'title_hi' => $r->title_hi ?: null,
                'speaker' => trim(preg_replace('/\s+/', ' ', "{$r->speaker_first} {$r->speaker_middle} {$r->speaker_last}")) ?: 'TBA', 'affiliation_id' => $aff[$r->aff_legacy_id] ?? null,
                'category' => $this->q['talk_category_map'][$r->talk_category_id] ?? 'seminar', 'discipline_id' => $disc[$r->discipline_id] ?? null,
                'subgroup' => $r->subgp_id ? (string) $r->subgp_id : null, 'talk_date' => $this->date($r->talk_date), 'talk_time' => $r->talk_time ?: null,
                'tentative_period' => $r->tentative_period ?: null]);
            $this->published($t);
            $n++;
        }
        $this->stats['talks'] = [$n, $n];
    }

    private function upsert($legacy, string $key, string $model, callable $map): array
    {
        $ids = [];
        foreach ($legacy->select($this->q[$key]) as $r) {
            $attrs = $map($r);
            $ids[$r->legacy_id] = $model::updateOrCreate(['legacy_id' => $r->legacy_id], $attrs)->id;
        }
        $this->stats[$key] = [count($ids), count($ids)];

        return $ids;
    }

    /** Content that was live on the old site is imported as published, owned by nobody, with a revision. */
    private function published($model, bool $visible = true): void
    {
        if (! $model->exists) {
            $model->status = $visible ? ContentStatus::Published : ContentStatus::Archived;
            $model->published_at = now();
        }
        $model->save();
    }

    private function date($v): ?string
    {
        if (! $v || str_starts_with((string) $v, '0000')) {
            return null;
        }
        try {
            return Carbon::parse($v)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }

    private function dateTime($d, $t): ?string
    {
        $date = $this->date($d);

        return $date ? trim($date.' '.(preg_match('/^\d{1,2}:\d{2}/', (string) $t) ? $t : '00:00')) : null;
    }
}
