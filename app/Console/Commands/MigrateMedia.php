<?php

namespace App\Console\Commands;

use App\Cms\SectionRegistry;
use App\Models\Media;
use App\Models\MediaCategory;
use App\Models\MediaUsage;
use App\Models\Meeting;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Person;
use App\Models\Talk;
use App\Services\MediaService;
use App\Services\MediaUsageService;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Moves every existing image into the media library and points content at library records:
 *  1. people photographs (photo_path → photo_media_id);
 *  2. image folders of the legacy website (people photos, homepage slideshow, campus photos, …);
 *  3. images embedded in pages, news, talks, meetings and biographies (rewritten to /media/{uuid}/…),
 *     and image fields of page sections that still hold a path.
 * Original files are left in place (old URLs keep working); run with --verify afterwards.
 */
class MigrateMedia extends Command
{
    protected $signature = 'hri:media-migrate
        {--source= : Legacy document root (default: HRI_LEGACY_ASSETS_PATH)}
        {--dirs=people/images,images/images_slideshow,photos,images/harish-chandra : Legacy image folders to import}
        {--no-unattached : Skip legacy people photos that match no current profile}
        {--dry-run : Report what would happen without writing}
        {--verify : Only check that every managed image and reference is intact}';

    protected $description = 'Migrate existing website images into the centralised media library';

    private const FOLDER_CATEGORY = ['people/images' => 'people', 'images/images_slideshow' => 'homepage', 'photos' => 'campus', 'images/harish-chandra' => 'general'];

    private array $stats = [];

    private array $missing = [];

    private array $external = [];

    private ?string $base = null;

    public function handle(MediaService $media, MediaUsageService $usage): int
    {
        if ($this->option('verify')) {
            return $this->verify($media, $usage);
        }
        $src = $this->option('source') ?: config('hri.legacy_assets_path');
        $this->base = $src && is_dir($src) ? rtrim(realpath($src), '/') : null;
        if (! $this->base) {
            $this->warn('Legacy document root not found ('.($src ?: 'not set').'); only files already on this server will be migrated.');
        }

        $this->people($media);
        $this->folders($media);
        foreach ([Page::class, NewsItem::class, Talk::class, Meeting::class, Person::class] as $model) {
            $model::query()->chunkById(100, fn ($rows) => $rows->each(fn (Model $m) => $this->content($m, $media)));
        }

        $this->table(['Step', 'Count'], collect($this->stats)->map(fn ($v, $k) => [$k, $v])->values()->all());
        if ($this->missing) {
            $this->warn(count($this->missing).' referenced image file(s) were not found (first 15):');
            foreach (array_slice(array_unique($this->missing), 0, 15) as $m) {
                $this->line("  · $m");
            }
        }
        if ($this->external) {
            $this->warn(count(array_unique($this->external)).' image(s) on other websites are still embedded; replace them via the editor (first 15):');
            foreach (array_slice(array_unique($this->external), 0, 15) as $m) {
                $this->line("  · $m");
            }
        }
        $this->info($this->option('dry-run') ? 'Dry run: nothing was written.' : 'Done. Now run: php artisan hri:media-migrate --verify');

        return self::SUCCESS;
    }

    private function count(string $k, int $n = 1): void
    {
        $this->stats[$k] = ($this->stats[$k] ?? 0) + $n;
    }

    /** 1. Profiles that still point at a photo file. */
    private function people(MediaService $media): void
    {
        Person::whereNull('photo_media_id')->whereNotNull('photo_path')->chunkById(200, function ($people) use ($media) {
            foreach ($people as $p) {
                // Prefer the original from the legacy site (higher resolution) over a downsized copy.
                $orig = $this->legacyPhotoPath($p->photo_path);
                [$file, $legacy] = $orig ? $this->resolve($orig) : [null, null];
                if (! $file) {
                    [$file, $legacy] = $this->resolve($p->photo_path);
                }
                if (! $file) {
                    $this->missing[] = "{$p->photo_path} ({$p->full_name})";

                    continue;
                }
                $m = $this->ingest($media, $file, [
                    'title' => $p->full_name, 'alt' => "Photograph of {$p->full_name}", 'category_id' => MediaCategory::idFor('people'),
                    'source' => 'HRI website (migrated)', 'legacy_path' => $this->legacyPhotoPath($p->photo_path) ?? $legacy,
                ]);
                if ($m && ! $this->option('dry-run')) {
                    $p->photo_media_id = $m->id;
                    $p->timestamps = false;
                    $p->save();
                }
                $this->count('people photos attached');
            }
        });
    }

    /** 2. Whole legacy image folders. */
    private function folders(MediaService $media): void
    {
        if (! $this->base) {
            return;
        }
        $bySlug = Person::whereNull('photo_media_id')->pluck('id', 'slug');
        foreach (array_filter(array_map('trim', explode(',', (string) $this->option('dirs')))) as $dir) {
            $root = realpath($this->base.'/'.$dir);
            if (! $root || ! str_starts_with($root, $this->base)) {
                continue;
            }
            $cat = MediaCategory::idFor(self::FOLDER_CATEGORY[$dir] ?? 'general');
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if (! $f->isFile() || ! preg_match('/\.(jpe?g|png|gif|webp)$/i', $f->getFilename()) || $f->getSize() < 200) {
                    continue;
                }
                $legacy = '/'.ltrim(substr($f->getPathname(), strlen($this->base)), '/');
                $slug = pathinfo($f->getFilename(), PATHINFO_FILENAME);
                $isPeople = $dir === 'people/images';
                $personId = $isPeople ? ($bySlug[$slug] ?? null) : null;
                if ($isPeople && ! $personId && $this->option('no-unattached')) {
                    continue;
                }
                if (Media::where('legacy_path', $legacy)->exists()) {
                    $this->count('already in library');

                    continue;
                }
                $person = $personId ? Person::find($personId) : null;
                $m = $this->ingest($media, $f->getPathname(), [
                    'title' => $person?->full_name ?? Str::headline(str_replace(['-', '_'], ' ', $slug)),
                    'alt' => $person ? "Photograph of {$person->full_name}" : null,
                    'category_id' => $cat, 'source' => 'HRI website (migrated)', 'legacy_path' => $legacy,
                    'tags' => ['legacy'],
                ]);
                if ($person && $m && ! $this->option('dry-run')) {
                    $person->photo_media_id = $m->id;
                    $person->timestamps = false;
                    $person->save();
                    $bySlug->forget($slug);
                    $this->count('people photos attached');
                }
                $this->count("folder: $dir");
            }
        }
    }

    /** 3. Embedded images and section image fields. */
    private function content(Model $model, MediaService $media): void
    {
        $changed = false;
        foreach (MediaUsageService::HTML as $col => $label) {
            if (is_string($html = $model->getAttribute($col)) && str_contains($html, '<img')) {
                $new = $this->rewriteHtml($html, $media, $model);
                if ($new !== $html) {
                    $model->setAttribute($col, $new);
                    $changed = true;
                }
            }
        }
        if ($model instanceof Page) {
            $types = SectionRegistry::types();
            $sections = $model->sections;
            foreach ($sections as $i => $s) {
                $before = $s['data'] ?? [];
                $sections[$i]['data'] = $this->sectionData($types[$s['type'] ?? '']['fields'] ?? [], (array) $before, $media, $model);
                $changed = $changed || $sections[$i]['data'] !== $before;
            }
            $model->sections = $sections;
        }
        if ($changed && ! $this->option('dry-run')) {
            $model->timestamps = false;
            $model->save();
            $this->count('content records updated');
        }
    }

    private function sectionData(array $schema, array $data, MediaService $media, Model $owner): array
    {
        foreach ($schema as $key => $f) {
            $v = $data[$key] ?? null;
            if ($f['type'] === 'image' && is_string($v) && $v !== '') {
                $m = $this->fromReference($v, $media, $data[$f['alt_field'] ?? 'alt'] ?? null, $owner);
                if ($m) {
                    $data[$key] = $m->id;
                }
            } elseif ($f['type'] === 'gallery') {
                $data[$key] = array_values(array_filter(array_map(function ($it) use ($media, $owner) {
                    if (isset($it['media'])) {
                        return $it;
                    }
                    $m = is_string($it['src'] ?? null) ? $this->fromReference($it['src'], $media, $it['alt'] ?? null, $owner) : null;

                    return $m ? array_filter(['media' => $m->id, 'alt' => $it['alt'] ?? null, 'caption' => $it['caption'] ?? null]) : null;
                }, (array) $v)));
            } elseif ($f['type'] === 'repeater') {
                $data[$key] = array_map(fn ($row) => $this->sectionData($f['fields'], (array) $row, $media, $owner), (array) $v);
            } elseif ($f['type'] === 'html' && is_string($v) && str_contains($v, '<img')) {
                $data[$key] = $this->rewriteHtml($v, $media, $owner);
            }
        }

        return $data;
    }

    private function rewriteHtml(string $html, MediaService $media, Model $owner): string
    {
        return preg_replace_callback('#<img\b[^>]*>#i', function ($x) use ($media, $owner) {
            if (! preg_match('#\bsrc\s*=\s*["\']([^"\']+)["\']#i', $x[0], $s) || str_starts_with($s[1], '/media/')) {
                return $x[0];
            }
            $alt = preg_match('#\balt\s*=\s*["\']([^"\']*)["\']#i', $x[0], $a) ? html_entity_decode($a[1], ENT_QUOTES | ENT_HTML5) : null;
            $m = $this->fromReference(html_entity_decode($s[1]), $media, $alt, $owner);
            if (! $m) {
                return $x[0];
            }
            $width = preg_match('#\bwidth\s*=\s*["\']?(\d+)#i', $x[0], $w) ? (int) $w[1] : 1024;
            $variant = $width <= 320 ? 'thumb' : ($width <= 640 ? 'small' : ($width <= 1024 ? 'medium' : 'large'));
            $this->count('embedded images re-linked');

            return '<img src="/media/'.$m->uuid.'/'.$variant.'" alt="'.e($alt ?? (string) $m->alt).'">';
        }, $html);
    }

    private function fromReference(string $src, MediaService $media, ?string $alt, Model $owner): ?Media
    {
        $base = $owner instanceof Page ? $owner->path : '/';
        [$file, $legacy] = $this->resolve($src, $base);
        if (! $file) {
            if (preg_match('#^(https?:)?//#i', $src) && ! $this->isOwnHost($src)) {
                $this->external[] = $src;
            } else {
                $this->missing[] = $src;
            }

            return null;
        }
        $title = $owner->getAttribute('title') ?? $owner->getAttribute('name') ?? null;

        return $this->ingest($media, $file, [
            'title' => Str::headline(pathinfo($file, PATHINFO_FILENAME)), 'alt' => filled($alt) ? $alt : null,
            'category_id' => MediaCategory::idFor($owner instanceof NewsItem ? 'news' : (($owner instanceof Talk || $owner instanceof Meeting) ? 'events' : 'general')),
            'source' => 'HRI website (migrated)', 'legacy_path' => $legacy, 'description' => $title ? "Used on: $title" : null,
        ]);
    }

    /** Map a URL/path used by old content to a file on disk. @return array{0:?string,1:?string} [file, legacy URL path] */
    private function resolve(string $src, string $pageBase = '/'): array
    {
        $src = trim(preg_replace('/[?#].*$/', '', $src));
        if (preg_match('#^(https?:)?//#i', $src)) {
            if (! $this->isOwnHost($src)) {
                return [null, null];
            }
            $src = parse_url((str_starts_with($src, '//') ? 'http:' : '').$src, PHP_URL_PATH) ?: '/';
        }
        if (! str_starts_with($src, '/')) {
            $src = rtrim(str_ends_with($pageBase, '/') ? $pageBase : dirname($pageBase), '/').'/'.$src;
        }
        $parts = [];
        foreach (explode('/', rawurldecode($src)) as $seg) {
            if ($seg === '..') {
                array_pop($parts);
            } elseif ($seg !== '' && $seg !== '.') {
                $parts[] = $seg;
            }
        }
        $legacy = '/'.implode('/', $parts);
        if (str_starts_with($legacy, '/storage/')) {
            $full = realpath(Storage::disk('public')->path(substr($legacy, 9)));
            $root = realpath(Storage::disk('public')->path(''));

            return [$full && $root && str_starts_with($full, $root) && is_file($full) ? $full : null, $legacy];
        }
        foreach (array_filter([$this->base, realpath(config('hri.legacy_assets_path') ?: '/nonexistent')]) as $root) {
            $full = realpath($root.$legacy);
            if ($full && str_starts_with($full, $root.'/') && is_file($full)) {
                return [$full, $legacy];
            }
        }

        return [null, $legacy];
    }

    private function legacyPhotoPath(string $photo): ?string
    {
        return preg_match('#^/storage/people/(\w+)/([^/]+)\.\w+$#', $photo, $m) ? "/people/images/{$m[1]}/{$m[2]}.jpg" : null;
    }

    private function isOwnHost(string $url): bool
    {
        $host = strtolower((string) parse_url((str_starts_with($url, '//') ? 'http:' : '').$url, PHP_URL_HOST));

        return in_array($host, ['hri.res.in', 'www.hri.res.in', strtolower((string) parse_url(config('app.url'), PHP_URL_HOST))], true);
    }

    private function ingest(MediaService $media, string $file, array $meta): ?Media
    {
        if ($this->option('dry-run')) {
            $this->count('files that would be imported');

            return null;
        }
        if (! empty($meta['legacy_path']) && ($m = Media::where('legacy_path', $meta['legacy_path'])->first())) {
            return $m;
        }
        if (! empty($meta['legacy_path']) && ! $this->isLegacyUrl($meta['legacy_path'])) {
            unset($meta['legacy_path']);
        }
        try {
            [$m, $dupe] = $media->ingest($file, array_filter($meta, fn ($v) => $v !== null));
            $this->count($dupe ? 'duplicates reused' : 'images imported');
            if ($dupe && blank($m->alt) && filled($meta['alt'] ?? null)) {
                $m->update(['alt' => $meta['alt']]);
            }

            return $m;
        } catch (Throwable $e) {
            $this->missing[] = basename($file).': '.($e instanceof ValidationException ? collect($e->errors())->flatten()->first() : $e->getMessage());
            $this->count('rejected files');

            return null;
        }
    }

    private function isLegacyUrl(string $p): bool
    {
        return ! str_starts_with($p, '/storage/') && ! str_starts_with($p, '/media/');
    }

    private function verify(MediaService $media, MediaUsageService $usage): int
    {
        $problems = [];
        Media::query()->chunkById(200, function ($items) use ($media, &$problems) {
            foreach ($items as $m) {
                if (! $media->exists($m)) {
                    $problems[] = "Media #{$m->id} ({$m->title}): one or more image files are missing.";
                }
            }
        });
        foreach (MediaUsage::doesntHave('media')->get() as $u) {
            $problems[] = "Usage #{$u->id} points at a deleted image.";
        }
        foreach ([Page::class, NewsItem::class, Talk::class, Meeting::class, Person::class] as $model) {
            $model::query()->chunkById(200, function ($rows) use ($usage) {
                foreach ($rows as $r) {
                    $usage->sync($r); // rebuild usage records from content
                }
            });
        }
        $unmigratedPeople = Person::whereNull('photo_media_id')->whereNotNull('photo_path')->count();
        if ($unmigratedPeople) {
            $problems[] = "$unmigratedPeople profile photo(s) are not yet in the library.";
        }
        $legacyImgs = Page::query()->get()->filter(fn ($p) => preg_match('#<img\b[^>]*\bsrc="(?!/media/)#i', json_encode($p->sections, JSON_UNESCAPED_SLASHES)))->count();
        if ($legacyImgs) {
            $problems[] = "$legacyImgs page(s) still embed images that are not in the library.";
        }
        $this->table(['Check', 'Result'], [
            ['Images in library', Media::count()],
            ['Images in use', Media::has('usages')->count()],
            ['Images without alt text (not decorative)', Media::where('is_decorative', false)->where(fn ($w) => $w->whereNull('alt')->orWhere('alt', ''))->count()],
            ['Legacy URLs mapped', Media::whereNotNull('legacy_path')->count()],
            ['Problems', count($problems)],
        ]);
        foreach (array_slice($problems, 0, 30) as $p) {
            $this->line("  ✗ $p");
        }
        if ($problems) {
            $this->error('Verification found problems. Do not remove legacy image files yet.');

            return self::FAILURE;
        }
        $this->info('All managed images and references verified.');

        return self::SUCCESS;
    }
}
