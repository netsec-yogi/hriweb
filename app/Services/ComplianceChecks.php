<?php

namespace App\Services;

use App\Models\ComplianceCheckResult;
use App\Models\Media;
use App\Models\Page;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use Throwable;

/**
 * Automated compliance indicators. They test the site the way a visitor receives it (over HTTP),
 * plus a few internal data checks. Results are evidence of monitoring, never a formal assessment.
 */
class ComplianceChecks
{
    public const CHECKS = [
        'availability' => 'Website availability',
        'https' => 'HTTPS enforcement and HSTS',
        'tls' => 'TLS certificate validity',
        'headers' => 'Security headers',
        'sitemap' => 'XML sitemap validity',
        'html' => 'HTML parse errors',
        'a11y' => 'Automated accessibility checks (WCAG subset)',
        'seo' => 'Basic SEO checks',
        'links' => 'Broken internal links',
        'freshness' => 'Content freshness',
        'media_alt' => 'Images without alternative text',
        'composer_audit' => 'PHP / Laravel dependency vulnerabilities',
        'npm_audit' => 'JavaScript dependency vulnerabilities',
    ];

    private string $base;

    private string $runId;

    /** @var array<string, array{status:int, body:string, headers:array}> */
    private array $pages = [];

    public function __construct(?string $base = null, private int $maxPages = 40)
    {
        $this->base = rtrim($base ?: (string) config('app.url'), '/');
        $this->runId = (string) Str::uuid();
    }

    /** @return list<ComplianceCheckResult> */
    public function run(array $only = []): array
    {
        $keys = $only ? array_values(array_intersect(array_keys(self::CHECKS), $only)) : array_keys(self::CHECKS);
        $out = [];
        foreach ($keys as $key) {
            try {
                [$status, $summary, $details] = $this->{'check'.Str::studly($key)}();
            } catch (Throwable $e) {
                [$status, $summary, $details] = ['error', 'Check could not run: '.Str::limit($e->getMessage(), 200), null];
            }
            $out[] = ComplianceCheckResult::create(['run_id' => $this->runId, 'check' => $key, 'status' => $status, 'summary' => Str::limit($summary, 490),
                'details' => $details, 'target' => $this->base]);
        }

        return $out;
    }

    private function get(string $url, bool $follow = true): Response
    {
        return Http::withHeaders(['User-Agent' => 'HRI-ComplianceMonitor/1.0'])->timeout(15)->withOptions(['allow_redirects' => $follow])->get($url);
    }

    private function abs(string $path): string
    {
        return str_starts_with($path, 'http') ? $path : $this->base.'/'.ltrim($path, '/');
    }

    // ── checks ────────────────────────────────────────────────────────────────

    private function checkAvailability(): array
    {
        $t = microtime(true);
        $r = $this->get($this->base.'/');
        $ms = (int) round((microtime(true) - $t) * 1000);

        return $r->successful()
            ? [$ms > 3000 ? 'warn' : 'pass', "Home page returned {$r->status()} in {$ms} ms.", ['ms' => $ms]]
            : ['fail', "Home page returned HTTP {$r->status()}.", ['ms' => $ms]];
    }

    private function checkHttps(): array
    {
        if (! str_starts_with($this->base, 'https://')) {
            return ['fail', 'The configured site URL does not use HTTPS.', null];
        }
        $plain = $this->get('http://'.substr($this->base, 8).'/', false);
        $redirects = in_array($plain->status(), [301, 308], true) && str_starts_with((string) $plain->header('Location'), 'https://');
        $hsts = (string) $this->get($this->base.'/')->header('Strict-Transport-Security');
        preg_match('/max-age=(\d+)/i', $hsts, $m);
        $problems = array_filter([
            $redirects ? null : 'HTTP is not permanently redirected to HTTPS',
            $hsts === '' ? 'Strict-Transport-Security header missing' : ((int) ($m[1] ?? 0) < 15552000 ? 'HSTS max-age below 180 days' : null),
        ]);

        return [$problems ? 'fail' : 'pass', $problems ? implode('; ', $problems).'.' : 'HTTP redirects to HTTPS and HSTS is set.', ['hsts' => $hsts]];
    }

    private function checkTls(): array
    {
        $host = parse_url($this->base, PHP_URL_HOST);
        if (! str_starts_with($this->base, 'https://') || ! $host) {
            return ['skip', 'Site is not served over HTTPS; no certificate to check.', null];
        }
        $ctx = stream_context_create(['ssl' => ['capture_peer_cert' => true, 'SNI_enabled' => true, 'peer_name' => $host]]);
        $fp = @stream_socket_client("ssl://$host:".(parse_url($this->base, PHP_URL_PORT) ?: 443), $errno, $err, 10, STREAM_CLIENT_CONNECT, $ctx);
        if (! $fp) {
            return ['fail', "TLS connection failed: $err", null];
        }
        $cert = openssl_x509_parse(stream_context_get_params($fp)['options']['ssl']['peer_certificate']);
        $proto = stream_get_meta_data($fp)['crypto']['protocol'] ?? null;
        fclose($fp);
        $days = (int) floor(($cert['validTo_time_t'] - time()) / 86400);
        $details = ['issuer' => $cert['issuer']['O'] ?? ($cert['issuer']['CN'] ?? null), 'expires' => date('Y-m-d', $cert['validTo_time_t']), 'days_left' => $days, 'protocol' => $proto];

        return [$days < 7 ? 'fail' : ($days < 30 ? 'warn' : 'pass'), "Certificate valid for {$days} more days (expires {$details['expires']}); negotiated ".($proto ?? 'unknown').'.', $details];
    }

    private function checkHeaders(): array
    {
        $r = $this->get($this->base.'/');
        $h = fn (string $n) => strtolower((string) $r->header($n));
        $problems = [];
        $csp = $h('Content-Security-Policy');
        if ($csp === '') {
            $problems[] = 'Content-Security-Policy missing';
        } elseif (str_contains($csp, "'unsafe-eval'") || preg_match("/script-src[^;]*'unsafe-inline'/", $csp)) {
            $problems[] = 'CSP allows unsafe script sources';
        }
        if ($h('X-Content-Type-Options') !== 'nosniff') {
            $problems[] = 'X-Content-Type-Options: nosniff missing';
        }
        if (! str_contains($csp, 'frame-ancestors') && $h('X-Frame-Options') === '') {
            $problems[] = 'No clickjacking protection (frame-ancestors / X-Frame-Options)';
        }
        if ($h('Referrer-Policy') === '') {
            $problems[] = 'Referrer-Policy missing';
        }
        if ($h('Permissions-Policy') === '') {
            $problems[] = 'Permissions-Policy missing';
        }
        if ($h('X-Powered-By') !== '') {
            $problems[] = 'X-Powered-By discloses the platform';
        }
        if (preg_match('#/\d#', $h('Server'))) {
            $problems[] = 'Server header discloses a version';
        }

        return [$problems ? 'fail' : 'pass', $problems ? implode('; ', $problems).'.' : 'All required security headers present.', ['problems' => $problems]];
    }

    private function sitemapUrls(): array
    {
        static $cache = [];
        if (isset($cache[$this->base])) {
            return $cache[$this->base];
        }
        $r = $this->get($this->base.'/sitemap.xml');
        if (! $r->successful()) {
            return $cache[$this->base] = [];
        }
        $prev = libxml_use_internal_errors(true);
        $xml = simplexml_load_string($r->body(), options: LIBXML_NONET);
        libxml_use_internal_errors($prev);
        if (! $xml) {
            return $cache[$this->base] = [];
        }
        $xml->registerXPathNamespace('s', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        return $cache[$this->base] = array_map('strval', $xml->xpath('//s:url/s:loc') ?: []);
    }

    private function checkSitemap(): array
    {
        $r = $this->get($this->base.'/sitemap.xml');
        if (! $r->successful()) {
            return ['fail', "sitemap.xml returned HTTP {$r->status()}.", null];
        }
        $urls = $this->sitemapUrls();
        if (! $urls) {
            return ['fail', 'sitemap.xml is not valid sitemaps.org XML or lists no URLs.', null];
        }
        $host = parse_url($this->base, PHP_URL_HOST);
        $foreign = array_values(array_filter($urls, fn ($u) => parse_url($u, PHP_URL_HOST) !== $host));
        $robots = $this->get($this->base.'/robots.txt');
        $declared = $robots->successful() && stripos($robots->body(), 'sitemap:') !== false;
        $problems = array_filter([$foreign ? count($foreign).' URL(s) on another host' : null, $declared ? null : 'robots.txt does not declare the sitemap']);

        return [$problems ? 'warn' : 'pass', count($urls).' URLs listed.'.($problems ? ' '.implode('; ', $problems).'.' : ''), ['count' => count($urls), 'foreign' => array_slice($foreign, 0, 10)]];
    }

    /** Fetch a sample of pages once and share them between the page-level checks. */
    private function sample(): array
    {
        if ($this->pages) {
            return $this->pages;
        }
        $urls = array_unique(array_merge([$this->base.'/'], array_slice($this->sitemapUrls(), 0, $this->maxPages - 1)));
        foreach ($urls as $u) {
            try {
                $r = $this->get($u);
                $this->pages[$u] = ['status' => $r->status(), 'body' => $r->body(), 'type' => (string) $r->header('Content-Type')];
            } catch (Throwable) {
                $this->pages[$u] = ['status' => 0, 'body' => '', 'type' => ''];
            }
        }

        return $this->pages;
    }

    /**
     * Inertia without server-side rendering sends an empty <div id="app" data-page="…"> shell; content checks on it would
     * report nonsense, so they are refused with a clear message instead.
     */
    private function unrendered(): ?array
    {
        $html = array_filter($this->sample(), fn ($p) => str_contains($p['type'], 'html') && $p['status'] === 200);
        $empty = array_filter($html, fn ($p) => preg_match('#<div[^>]*\bdata-page=(["\'])[^"\']*\1[^>]*>\s*</div>#', $p['body']));

        return $html && count($empty) === count($html)
            ? ['fail', 'Pages are not server-side rendered (Inertia SSR is off or not running), so search engines and this check see empty pages. Start the hri-ssr service.', null]
            : null;
    }

    /** Parse with the HTML5 parser; returns [document, parse errors]. */
    private function parse(string $html): array
    {
        $errors = [];
        set_error_handler(function ($no, $msg) use (&$errors) {
            $errors[] = preg_replace('/^.*?(tokenizer|tree) error /i', '', $msg);

            return true;
        });
        try {
            $doc = \Dom\HTMLDocument::createFromString($html, LIBXML_NOERROR);
        } finally {
            restore_error_handler();
        }

        return [$doc, $errors];
    }

    private function checkHtml(): array
    {
        if ($r = $this->unrendered()) {
            return $r;
        }
        $bad = [];
        $total = 0;
        foreach ($this->sample() as $u => $p) {
            if (! str_contains($p['type'], 'html') || $p['status'] !== 200) {
                continue;
            }
            [, $errors] = $this->parse($p['body']);
            $total += count($errors);
            if ($errors) {
                $bad[] = ['url' => $u, 'errors' => array_slice(array_unique($errors), 0, 5)];
            }
            if (! preg_match('/^\s*<!doctype html>/i', $p['body'])) {
                $bad[] = ['url' => $u, 'errors' => ['Missing HTML5 doctype']];
            }
        }
        $n = count($this->sample());

        return [$bad ? 'warn' : 'pass', $bad ? count($bad)." of {$n} pages have markup errors ({$total} in total)." : "{$n} pages parsed without markup errors.", ['pages' => array_slice($bad, 0, 20)]];
    }

    private function checkA11y(): array
    {
        if ($r = $this->unrendered()) {
            return $r;
        }
        $issues = [];
        foreach ($this->sample() as $u => $p) {
            if (! str_contains($p['type'], 'html') || $p['status'] !== 200) {
                continue;
            }
            [$doc] = $this->parse($p['body']);
            $found = [];
            if (! $doc->documentElement?->getAttribute('lang')) {
                $found[] = '<html> has no lang attribute (3.1.1)';
            }
            if (trim((string) $doc->title) === '') {
                $found[] = 'Page has no title (2.4.2)';
            }
            if (! $doc->querySelector('a[href^="#"]')) {
                $found[] = 'No skip link (2.4.1)';
            }
            if (! $doc->querySelector('main, [role="main"]')) {
                $found[] = 'No main landmark (1.3.1)';
            }
            $noAlt = count($doc->querySelectorAll('img:not([alt])'));
            if ($noAlt) {
                $found[] = "$noAlt image(s) without an alt attribute (1.1.1)";
            }
            $last = 0;
            foreach ($doc->querySelectorAll('h1, h2, h3, h4, h5, h6') as $h) {
                $lvl = (int) substr($h->tagName, 1);
                if ($last && $lvl > $last + 1) {
                    $found[] = "Heading level skipped (h$last → h$lvl) (1.3.1)";
                    break;
                }
                $last = $lvl;
            }
            foreach ($doc->querySelectorAll('input:not([type="hidden"]):not([type="submit"]):not([type="button"]), select, textarea') as $f) {
                $id = $f->getAttribute('id');
                $labelled = $f->getAttribute('aria-label') || $f->getAttribute('aria-labelledby') || $f->closest('label')
                    || ($id && $doc->querySelector('label[for="'.addcslashes($id, '"\\').'"]'));
                if (! $labelled) {
                    $found[] = 'Form field without a label (3.3.2 / 4.1.2)';
                    break;
                }
            }
            foreach ($doc->querySelectorAll('a[href], button') as $a) {
                if (trim($a->textContent) === '' && ! $a->getAttribute('aria-label') && ! $a->getAttribute('aria-labelledby') && ! $a->querySelector('img[alt]:not([alt=""])')) {
                    $found[] = 'Link or button with no accessible name (2.4.4 / 4.1.2)';
                    break;
                }
            }
            $ids = [];
            foreach ($doc->querySelectorAll('[id]') as $el) {
                $ids[] = $el->getAttribute('id');
            }
            if (count($ids) !== count(array_unique($ids))) {
                $found[] = 'Duplicate id attributes (4.1.2)';
            }
            if ($found) {
                $issues[] = ['url' => $u, 'issues' => $found];
            }
        }
        $n = count($this->sample());

        return [$issues ? 'warn' : 'pass', ($issues ? count($issues)." of {$n} pages have automatically detectable issues." : "No automatically detectable issues on {$n} pages.")
            .' Automated tools find only part of WCAG; manual testing is still required.', ['pages' => array_slice($issues, 0, 30)]];
    }

    private function checkSeo(): array
    {
        if ($r = $this->unrendered()) {
            return $r;
        }
        $issues = [];
        $titles = [];
        foreach ($this->sample() as $u => $p) {
            if (! str_contains($p['type'], 'html') || $p['status'] !== 200) {
                continue;
            }
            [$doc] = $this->parse($p['body']);
            $t = trim((string) $doc->title);
            $titles[$t][] = $u;
            $desc = $doc->querySelector('meta[name="description"]')?->getAttribute('content');
            $found = array_filter([
                mb_strlen($t) < 10 || mb_strlen($t) > 70 ? 'Title length '.mb_strlen($t).' (aim for 10–70)' : null,
                ! $desc ? 'No meta description' : (mb_strlen($desc) > 170 ? 'Meta description too long' : null),
                $doc->querySelector('link[rel="canonical"]') ? null : 'No canonical link',
                $doc->querySelector('meta[name="viewport"]') ? null : 'No viewport meta',
                count($doc->querySelectorAll('h1')) === 1 ? null : count($doc->querySelectorAll('h1')).' h1 elements',
            ]);
            if ($found) {
                $issues[] = ['url' => $u, 'issues' => array_values($found)];
            }
        }
        $dupes = array_filter($titles, fn ($urls) => count($urls) > 1);

        return [$issues || $dupes ? 'warn' : 'pass', count($issues).' page(s) with SEO issues; '.count($dupes).' duplicate title(s).',
            ['pages' => array_slice($issues, 0, 30), 'duplicate_titles' => array_slice(array_map(fn ($u) => array_slice($u, 0, 3), $dupes), 0, 10, true)]];
    }

    private function checkLinks(): array
    {
        if ($r = $this->unrendered()) {
            return $r;
        }
        $host = parse_url($this->base, PHP_URL_HOST);
        $links = [];
        foreach ($this->sample() as $u => $p) {
            if (! str_contains($p['type'], 'html')) {
                continue;
            }
            [$doc] = $this->parse($p['body']);
            foreach ($doc->querySelectorAll('a[href]') as $a) {
                $href = trim($a->getAttribute('href'));
                if ($href === '' || preg_match('/^(#|mailto:|tel:|javascript:)/i', $href)) {
                    continue;
                }
                $abs = str_starts_with($href, '//') ? 'https:'.$href : (preg_match('#^https?://#i', $href) ? $href : $this->abs($href));
                $path = (string) parse_url($abs, PHP_URL_PATH);
                if (parse_url($abs, PHP_URL_HOST) === $host && ! \Illuminate\Support\Str::startsWith($path, config('hri.compliance.skip_link_prefixes', []))) {
                    $links[strtok($abs, '#')] ??= $u;
                }
            }
        }
        $links = array_slice($links, 0, 300, true);
        $broken = [];
        foreach ($links as $l => $from) {
            $status = $this->pages[$l]['status'] ?? null;
            if ($status === null) {
                try {
                    $status = Http::withHeaders(['User-Agent' => 'HRI-ComplianceMonitor/1.0'])->timeout(15)->head($l)->status();
                    if ($status === 405) {
                        $status = $this->get($l)->status();
                    }
                } catch (Throwable) {
                    $status = 0;
                }
            }
            if ($status === 0 || $status >= 400) {
                $broken[] = ['url' => $l, 'status' => $status, 'found_on' => $from];
            }
        }

        return [$broken ? 'fail' : 'pass', count($broken).' broken of '.count($links).' internal links checked.', ['broken' => array_slice($broken, 0, 50)]];
    }

    private function checkFreshness(): array
    {
        $months = 12;
        $stale = Page::where('status', 'published')->where('updated_at', '<', now()->subMonths($months))->orderBy('updated_at')->limit(50)->get(['path', 'updated_at']);
        $count = Page::where('status', 'published')->where('updated_at', '<', now()->subMonths($months))->count();

        return [$count ? 'warn' : 'pass', $count ? "$count published page(s) not reviewed in the last $months months." : "All published pages were updated within $months months.",
            ['pages' => $stale->map(fn ($p) => ['path' => $p->path, 'updated' => $p->updated_at->toDateString()])->all()]];
    }

    private function checkMediaAlt(): array
    {
        $n = Media::whereNull('alt')->where('is_decorative', false)->count();
        $public = Media::whereNull('alt')->where('is_decorative', false)->whereHas('usages')->count();

        return [$public ? 'warn' : 'pass', "$n library image(s) lack alternative text; $public of them are used on published content.", ['missing' => $n, 'in_use' => $public]];
    }

    private function checkComposerAudit(): array
    {
        $r = Process::path(base_path())->timeout(120)->run(['composer', 'audit', '--locked', '--format=json', '--no-interaction']);
        $json = json_decode($r->output(), true);
        if (! is_array($json)) {
            return ['skip', 'composer is not available on this server; run the audit in CI.', null];
        }
        $adv = collect($json['advisories'] ?? [])->flatten(1);
        $abandoned = array_keys(array_filter($json['abandoned'] ?? []));

        return [$adv->isNotEmpty() ? 'fail' : ($abandoned ? 'warn' : 'pass'),
            $adv->count().' known vulnerabilit'.($adv->count() === 1 ? 'y' : 'ies').' in PHP dependencies'.($abandoned ? '; '.count($abandoned).' abandoned package(s)' : '').'.',
            ['advisories' => $adv->map(fn ($a) => ['package' => $a['packageName'] ?? null, 'title' => $a['title'] ?? null, 'cve' => $a['cve'] ?? null, 'severity' => $a['severity'] ?? null])->take(30)->values()->all(),
                'abandoned' => $abandoned]];
    }

    private function checkNpmAudit(): array
    {
        if (! is_file(base_path('package-lock.json'))) {
            return ['skip', 'No package-lock.json.', null];
        }
        $r = Process::path(base_path())->timeout(120)->run(['npm', 'audit', '--omit=dev', '--json']);
        $json = json_decode($r->output(), true);
        if (! is_array($json) || ! isset($json['metadata'])) {
            return ['skip', 'npm is not available on this server; run the audit in CI.', null];
        }
        $v = $json['metadata']['vulnerabilities'] ?? [];
        $serious = ($v['high'] ?? 0) + ($v['critical'] ?? 0);
        $total = $v['total'] ?? array_sum($v);

        return [$serious ? 'fail' : ($total ? 'warn' : 'pass'), "$total known vulnerabilit".($total === 1 ? 'y' : 'ies')." in production JavaScript dependencies ($serious high/critical).", ['counts' => $v]];
    }
}
