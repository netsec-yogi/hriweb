<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/** Copies allow-listed legacy files (PDFs, images) so they keep their exact public URLs. Uses docs/url-inventory.csv. */
class SyncLegacyAssets extends Command
{
    protected $signature = 'hri:sync-legacy-assets {root : Legacy web root} {--dest= : Destination (default HRI_LEGACY_ASSETS_PATH)}';

    protected $description = 'Copy legacy static files to the legacy asset directory, preserving their URLs';

    public function handle(): int
    {
        $root = realpath($this->argument('root'));
        $dest = $this->option('dest') ?: config('hri.legacy_assets_path');
        $csv = base_path('docs/url-inventory.csv');
        if (! $root || ! is_readable($csv)) {
            $this->error('Legacy root or docs/url-inventory.csv not found.');

            return self::FAILURE;
        }
        $fh = fopen($csv, 'r');
        fgetcsv($fh, escape: '\\');
        $n = 0;
        while ($row = fgetcsv($fh, escape: '\\')) {
            [$url, $kind, $action] = $row;
            if ($kind !== 'file' || ! str_starts_with($action, 'serve-as-static-asset')) {
                continue;
            }
            $src = realpath($root.$url);
            if (! $src || ! str_starts_with($src, $root.'/') || is_link($root.$url)) {
                continue;
            }
            File::ensureDirectoryExists(dirname($dest.$url), 0755);
            copy($src, $dest.$url);
            $n++;
        }
        $this->info("Copied $n files to $dest");

        return self::SUCCESS;
    }
}
