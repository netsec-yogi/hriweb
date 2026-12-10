<?php

namespace App\Console\Commands;

use App\Enums\ContentStatus;
use App\Models\Page;
use App\Services\HtmlSanitizer;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/**
 * Imports static legacy pages (dir/index.php + one *.html.php fragment, and root *.html files)
 * into the CMS at their original paths. Content is sanitised; existing CMS pages are never overwritten.
 */
class ImportLegacyPages extends Command
{
    protected $signature = 'hri:import-legacy-pages {root? : Legacy web root (default: the copy bundled in database/legacy/source)} {--force : Overwrite pages that were imported earlier and not edited since}';

    protected $description = 'Import static legacy pages into the CMS at their original URLs';

    /** Root-level standalone HTML pages linked from the legacy navigation. */
    private const ROOT_HTML = [
        '/director.html' => 'Director', '/registrar.html' => 'Registrar', '/dean-all.html' => 'Deans', '/cvo.html' => 'Chief Vigilance Officer',
        '/director-hi.html' => 'निदेशक', '/registrar-hi.html' => 'कुलसचिव', '/dean-all-hi.html' => 'अधिष्ठाता', '/cvo-hi.html' => 'मुख्य सतर्कता अधिकारी',
    ];

    public function handle(HtmlSanitizer $sanitizer): int
    {
        $root = rtrim(realpath($this->argument('root') ?? database_path('legacy/source')) ?: '', '/');
        if (! $root || ! is_dir($root)) {
            $this->error('Legacy root not found.');

            return self::FAILURE;
        }
        $map = json_decode(file_get_contents(database_path('legacy/static-pages.json')), true);
        foreach (self::ROOT_HTML as $path => $title) {
            $map[$path] = ['fragment' => ltrim($path, '/'), 'title' => $title, 'locale' => str_contains($path, '-hi') ? 'hi' : 'en'];
        }
        $created = $skipped = 0;
        foreach ($map as $path => $info) {
            $file = realpath($root.'/'.$info['fragment']);
            if (! $file || ! str_starts_with($file, $root.'/')) {
                $this->warn("missing: {$info['fragment']}");

                continue;
            }
            $html = file_get_contents($file);
            if (str_ends_with($file, '.html') && preg_match('#<body[^>]*>(.*)</body>#is', $html, $m)) {
                $html = $m[1];
            }
            $html = $this->normalise($html);
            $title = $info['title'] ?: (preg_match('#<h[12][^>]*>(.*?)</h[12]>#is', $html, $h) ? trim(strip_tags($h[1])) : Str::headline(basename(rtrim($path, '/'))));
            $clean = $sanitizer->clean($html);

            $existing = Page::withTrashed()->where('path', Page::normalizePath($path))->first();
            if ($existing && (! $this->option('force') || $existing->updated_at->gt($existing->created_at->addMinute()))) {
                $skipped++;

                continue;
            }
            $page = $existing ?? new Page;
            $page->fill(['path' => $path, 'locale' => $info['locale'], 'title' => html_entity_decode(strip_tags($title)), 'layout' => 'standard',
                'summary' => Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($clean))), 300, '…'),
                'sections' => [['id' => 'legacy', 'type' => 'legacy_html', 'visible' => true, 'data' => ['html' => $clean]]],
                'legacy_source' => $info['fragment']]);
            $page->status = ContentStatus::Published;
            $page->published_at ??= now();
            $page->save();
            $created++;
        }
        cache()->flush();
        $this->info("Imported $created pages, skipped $skipped existing.");

        return self::SUCCESS;
    }

    /** Strip presentational legacy markup and rewrite absolute links to the same host as relative. */
    private function normalise(string $html): string
    {
        $html = preg_replace('#<!--.*?-->#s', '', $html);            // includes commented-out notices
        $html = preg_replace('#<(style|script|marquee)\b.*?</\1>#is', '', $html);
        $html = preg_replace('#https?://(www\.)?hri\.res\.in(?=/)#i', '', $html);
        $html = preg_replace('#\s(class|id|style|align|bgcolor|border|cellpadding|cellspacing|valign|width|height)="[^"]*"#i', '', $html);
        $html = preg_replace('#<h1\b#i', '<h2', preg_replace('#</h1>#i', '</h2>', $html)); // page title supplies the h1

        return $html;
    }
}
