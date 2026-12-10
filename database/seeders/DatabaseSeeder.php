<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Safe in production: idempotent, never overwrites edited content. No demo accounts are created. */
    public function run(): void
    {
        $this->call([RolesAndPermissionsSeeder::class, ReferenceDataSeeder::class, MenuSeeder::class, HomePageSeeder::class, LegacyPagesSeeder::class, GigwPagesSeeder::class, ComplianceRegisterSeeder::class]);
    }
}
