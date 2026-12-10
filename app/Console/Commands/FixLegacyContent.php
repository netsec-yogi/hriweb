<?php

namespace App\Console\Commands;

use App\Models\Page;
use App\Models\Redirect;
use App\Services\AuditLogger;
use Illuminate\Console\Command;

/**
 * Repairs known defects in imported legacy content: links to URLs that no longer exist (or never existed on
 * the old site either) and duplicate page titles. Idempotent; run after every legacy import (the deploy seeder runs it too).
 * Titles are only changed while they still hold the imported duplicate value, so editors' changes are never overwritten.
 */
class FixLegacyContent extends Command
{
    protected $signature = 'hri:fix-legacy-content {--dry-run : Report what would change}';

    protected $description = 'Fix dead legacy links and duplicate titles in imported pages.';

    /** Dead legacy URL => current URL. Also installed as permanent redirects for inbound links from other sites. */
    public const LINKS = [
        '/library.html' => '/about/facilities/library/',
        '/cluster/' => '/about/facilities/cluster/',
        '/responsive/' => '/',
    ];

    /** List items linking to the retired intranet admin login (now 410 Gone) are removed. */
    private const REMOVE_ITEMS = ['/webadmin/'];

    /** path => [imported duplicate title, distinct title] */
    public const TITLES = [
        '/about/' => ['History of HRI', 'About HRI'],
        '/academics/mathematics/inspire-ramanujan-fellowships/' => ['Inspire/Ramanujan Fellowships at HRI', 'Inspire/Ramanujan Fellowships in Mathematics'],
        '/academics/physics/inspire-ramanujan-fellowships/' => ['Inspire/Ramanujan Fellowships at HRI', 'Inspire/Ramanujan Fellowships in Physics'],
    ];

    public function handle(AuditLogger $audit): int
    {
        $dry = (bool) $this->option('dry-run');
        $changed = 0;

        foreach (Page::withTrashed()->get() as $page) {
            $sections = $page->sections ?? [];
            $fixes = [];
            foreach ($sections as $i => $s) {
                $html = $s['data']['html'] ?? null;
                if (! is_string($html)) {
                    continue;
                }
                $new = $html;
                foreach (self::LINKS as $from => $to) {
                    $new = preg_replace('#href=(["\'])'.preg_quote($from, '#').'\1#', 'href="'.$to.'"', $new, -1, $n);
                    if ($n) {
                        $fixes[] = "$from → $to ($n)";
                    }
                }
                foreach (self::REMOVE_ITEMS as $dead) {
                    $new = preg_replace('#[ \t]*<li>\s*<a[^>]*href=(["\'])'.preg_quote($dead, '#').'\1[^>]*>.*?</a>.*?</li>\s*#su', '', $new, -1, $n);
                    if ($n) {
                        $fixes[] = "removed link to $dead ($n)";
                    }
                }
                $sections[$i]['data']['html'] = $new;
            }

            $title = null;
            if (isset(self::TITLES[$page->path]) && $page->title === self::TITLES[$page->path][0]) {
                $title = self::TITLES[$page->path][1];
                $fixes[] = "title “{$page->title}” → “{$title}”";
            }
            if (! $fixes) {
                continue;
            }
            $changed++;
            $this->line("{$page->path}: ".implode('; ', $fixes));
            if ($dry) {
                continue;
            }
            $old = ['title' => $page->title];
            $page->sections = $sections;
            if ($title) {
                $page->title = $title;
            }
            $page->saveQuietly(); // content correction, not an editorial change: keep the status and published date
            $audit->log('pages.legacy_content_fixed', $page, $old, ['title' => $page->title, 'fixes' => $fixes]);
        }

        if (! $dry) {
            foreach (self::LINKS as $from => $to) {
                Redirect::firstOrCreate(['from_path' => $from], ['to_url' => $to, 'status_code' => 301]);
            }
            cache()->forget('sitemap.xml');
            cache()->forget('home:page');
        }
        $this->info(($dry ? 'Would change ' : 'Changed ')."$changed page(s).");

        return self::SUCCESS;
    }
}
