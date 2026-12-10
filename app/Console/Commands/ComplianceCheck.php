<?php

namespace App\Console\Commands;

use App\Services\ComplianceChecks;
use Illuminate\Console\Command;

class ComplianceCheck extends Command
{
    protected $signature = 'hri:compliance-check {--url= : Site to check (default APP_URL)} {--only=* : Run only these checks} {--pages=40 : Pages to sample from the sitemap}';

    protected $description = 'Run automated compliance indicators (availability, TLS, headers, sitemap, HTML, accessibility, links, SEO, freshness, dependency audits).';

    public function handle(): int
    {
        $results = (new ComplianceChecks($this->option('url'), max(1, (int) $this->option('pages'))))->run($this->option('only'));
        $this->table(['Check', 'Result', 'Summary'], array_map(fn ($r) => [ComplianceChecks::CHECKS[$r->check], strtoupper($r->status), $r->summary], $results));
        $this->line('Automated results are monitoring indicators. They are not a formal or independent assessment.');

        return collect($results)->contains('status', 'fail') ? self::FAILURE : self::SUCCESS;
    }
}
