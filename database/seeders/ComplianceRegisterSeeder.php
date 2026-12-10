<?php

namespace Database\Seeders;

use App\Models\ComplianceRequirement;
use App\Models\ComplianceStandard;
use App\Services\ComplianceService;
use Illuminate\Database\Seeder;

/**
 * Seeds the standards register. Re-runnable and non-destructive: existing standards and requirements
 * (including ones an administrator removed) are never modified, so Admin Portal edits always win.
 */
class ComplianceRegisterSeeder extends Seeder
{
    public function run(): void
    {
        foreach (require database_path('data/compliance-register.php') as $def) {
            $reqs = $def['requirements'];
            unset($def['requirements']);
            $s = ComplianceStandard::withTrashed()->where('key', $def['key'])->first();
            if ($s?->trashed()) {
                continue;
            }
            $new = ! $s;
            $s ??= ComplianceStandard::create([...$def, 'compliance_status' => 'in_progress', 'certification_status' => 'none', 'publication_mode' => 'manual']);
            foreach (array_values($reqs) as $i => $r) {
                [$ref, $title, $obligation, $status, $impl] = $r;
                ComplianceRequirement::firstOrCreate(['standard_id' => $s->id, 'ref' => $ref, 'title' => $title], [
                    'obligation' => $obligation, 'status' => $status, 'implementation' => $impl ?: null,
                    'check_key' => $r[5] ?? null, 'condition_note' => $r[6] ?? null, 'sort' => $i,
                ]);
            }
            if ($new) {
                // Publish the initial register (all "implementation in progress") so the public page is accurate from day one.
                app(ComplianceService::class)->publish($s->refresh(), null);
            }
        }
    }
}
