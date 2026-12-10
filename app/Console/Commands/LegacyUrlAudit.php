<?php

namespace App\Console\Commands;

use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

/**
 * Checks that every legacy URL the site is expected to answer (bundled legacy pages, root *.html pages,
 * redirect sources, menu links and links inside page content) resolves to 200 or an intended 3xx.
 * Requests go through the application in-process, so it works on any host without network access.
 * Run after every deployment; exits non-zero when anything returns 4xx/5xx.
 */
class LegacyUrlAudit extends Command
{
    protected $signature = 'hri:legacy-url-audit {--all : Also check links to files (PDFs, images), not only pages and legacy .html/.php URLs}';

    protected $description = 'Verify that legacy institutional URLs resolve (no unintended 404s)';

    public function handle(Kernel $kernel): int
    {
        $urls = array_keys(json_decode(file_get_contents(database_path('legacy/static-pages.json')), true));
        foreach (['director', 'registrar', 'dean-all', 'cvo'] as $p) {
            array_push($urls, "/$p.html", "/$p-hi.html");
        }
        $urls = array_merge($urls, Redirect::pluck('from_path')->all(), MenuItem::pluck('url')->all());
        foreach (Page::live()->get(['sections']) as $page) {
            preg_match_all('#href="([^"]+)"#', json_encode($page->sections, JSON_UNESCAPED_SLASHES), $m);
            $urls = array_merge($urls, array_map('stripslashes', $m[1]));
        }

        $check = [];
        foreach ($urls as $u) {
            $u = preg_replace('#^https?://(www\.)?hri\.res\.in(?=/)#', '', trim((string) $u));
            if (! str_starts_with($u, '/') || str_starts_with($u, '//')) {
                continue;
            }
            $u = strtok($u, '#');
            if ($this->option('all') || preg_match('#\.(html?|php)(\?|$)#', $u) || ! str_contains(basename($u), '.')) {
                $check[$u] = true;
            }
        }
        $rows = [];
        $bad = 0;
        foreach (array_keys($check) as $u) {
            $res = $kernel->handle($req = Request::create($u, 'GET', server: ['HTTP_HOST' => parse_url(config('app.url'), PHP_URL_HOST) ?: 'localhost']));
            $kernel->terminate($req, $res);
            $code = $res->getStatusCode();
            if ($code >= 400 && $code !== 410) { // 410 = intentionally retired (Redirects register)
                $bad++;
                $rows[] = [$code, $u, ''];
            } elseif ($code >= 300 && $this->getOutput()->isVerbose()) {
                $rows[] = [$code, $u, $res->headers->get('Location')];
            }
        }
        if ($rows) {
            $this->table(['Status', 'URL', 'Location'], $rows);
        }
        $this->line(count($check).' URLs checked, '.$bad.' failing.');

        return $bad ? self::FAILURE : self::SUCCESS;
    }
}
