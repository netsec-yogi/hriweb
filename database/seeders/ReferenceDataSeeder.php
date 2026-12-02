<?php

namespace Database\Seeders;

use App\Models\Designation;
use App\Models\Discipline;
use App\Models\MediaCategory;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Mathematics', 'गणित', 1], ['Physics', 'भौतिकी', 2], ['Administration', 'प्रशासन', 3]] as [$name, $hi, $legacy]) {
            Discipline::updateOrCreate(['slug' => $name], ['name' => $name, 'name_hi' => $hi]);
        }
        // Default designation set; the legacy importer maps legacy designations onto these groups.
        $rows = [
            ['Director', 'fac', 1], ['Senior Professor', 'fac', 10], ['Professor', 'fac', 20], ['Associate Professor', 'fac', 30], ['Reader', 'fac', 35],
            ['Assistant Professor', 'fac', 40], ['Adjunct Faculty', 'adjunct-fac', 50], ['Visiting Professor', 'visit-fac', 60], ['Visiting Scientist', 'visit-fac', 61],
            ['Postdoctoral Fellow', 'pdf', 70], ['Graduate Student', 'grad-stu', 80], ['M.Sc. Student', 'msc-stu', 90],
            ['Registrar', 'staff', 100], ['Administrative Officer', 'staff', 110], ['Technical Officer', 'staff', 120], ['Staff', 'staff', 200],
        ];
        foreach ($rows as [$name, $group, $rank]) {
            Designation::firstOrCreate(['name' => $name], ['group' => $group, 'rank' => $rank]);
        }
        $sort = 0;
        foreach (MediaCategory::SYSTEM as $slug => $name) {
            MediaCategory::updateOrCreate(['slug' => $slug], ['name' => $name, 'is_system' => true, 'sort' => $sort += 10]);
        }
    }
}
