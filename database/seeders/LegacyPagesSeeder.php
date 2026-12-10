<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

/**
 * Imports the legacy static pages (/registrar.html, /director.html, /contact/, /about/facilities/library/ …)
 * from the copy bundled in database/legacy/source, at their original URLs. Never overwrites existing pages,
 * so it is safe to run on every deployment.
 */
class LegacyPagesSeeder extends Seeder
{
    public function run(): void
    {
        Artisan::call('hri:import-legacy-pages');
        $this->command?->info(trim(Artisan::output()));
    }
}
