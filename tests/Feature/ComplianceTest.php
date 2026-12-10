<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\ComplianceCheckResult;
use App\Models\ComplianceEvidence;
use App\Models\ComplianceRequirement;
use App\Models\ComplianceStandard;
use App\Models\User;
use App\Services\ComplianceChecks;
use Database\Seeders\ComplianceRegisterSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComplianceTest extends TestCase
{
    use RefreshDatabase;

    private string $p;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolesAndPermissionsSeeder::class, ReferenceDataSeeder::class, ComplianceRegisterSeeder::class]);
        config(['hri.enforce_ip_binding' => false]);
        $this->p = '/'.config('hri.admin_prefix');
        Storage::fake('local');
    }

    private function as(string $role, bool $fresh2fa = true): User
    {
        $u = User::firstOrCreate(['email' => "$role@hri.res.in"], ['name' => ucfirst($role), 'password' => 'x']);
        $u->syncRoles([$role]);
        $u->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => $fresh2fa ? time() : time() - 3600, 'admin.last_activity' => time()]);

        return $u;
    }

    private function gigw(): ComplianceStandard
    {
        return ComplianceStandard::where('key', 'gigw-3')->firstOrFail();
    }

    private function resolveAll(ComplianceStandard $s): void
    {
        $s->requirements()->whereNotIn('status', ComplianceRequirement::RESOLVED)->update(['status' => 'implemented']);
    }

    private function certificate(?ComplianceStandard $s = null): ComplianceEvidence
    {
        $this->post("$this->p/compliance/evidence", ['kind' => 'certificate', 'title' => 'STQC certificate', 'standard_id' => $s?->id, 'agency' => 'STQC',
            'file' => UploadedFile::fake()->createWithContent('cert.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF")])->assertSessionHasNoErrors();

        return ComplianceEvidence::latest('id')->firstOrFail();
    }

    public function test_register_is_seeded_honestly_and_nothing_is_claimed_in_the_footer(): void
    {
        $this->assertGreaterThanOrEqual(20, ComplianceStandard::count());
        $this->assertSame(0, ComplianceStandard::where('compliance_status', 'compliant')->count());
        $this->assertSame(0, ComplianceStandard::where('certification_status', '!=', 'none')->count());
        foreach (['mandatory', 'conditional', 'recommended'] as $o) {
            $this->assertTrue(ComplianceRequirement::where('obligation', $o)->exists(), "no $o requirements");
        }
        // Re-running the seeder never overwrites admin edits.
        $this->gigw()->update(['short_name' => 'GIGW (edited)']);
        $this->seed(ComplianceRegisterSeeder::class);
        $this->assertSame('GIGW (edited)', $this->gigw()->fresh()->short_name);

        $this->get('/')->assertOk()->assertInertia(fn ($page) => $page->where('compliance', [])->etc());
        $this->get('/website-compliance/')->assertOk()->assertInertia(fn ($page) => $page->component('Site/Compliance')
            ->where('groups.compliant', [])->where('groups.certified', [])->has('groups.other.0')->etc());
    }

    public function test_verification_is_blocked_while_mandatory_requirements_are_open_and_publishing_drives_the_footer(): void
    {
        $s = $this->gigw();
        $this->as('compliance-reviewer');
        $this->post("$this->p/compliance/standards/{$s->id}/verify", ['note' => 'Checked by the web team on all templates.'])->assertSessionHasErrors('verify');
        $this->assertSame('in_progress', $s->fresh()->compliance_status);

        $this->resolveAll($s);
        $this->post("$this->p/compliance/standards/{$s->id}/verify", ['note' => 'Checked by the web team on all templates.'])->assertSessionHasNoErrors();
        $s->refresh();
        $this->assertSame('compliant', $s->compliance_status);
        $this->assertSame('none', $s->certification_status, 'verification must never imply certification');
        $this->assertTrue($s->has_unpublished_changes);

        // Manual mode: not public until published; the reviewer cannot publish.
        $this->get('/')->assertInertia(fn ($page) => $page->where('compliance', [])->etc());
        $this->post("$this->p/compliance/standards/{$s->id}/publish")->assertForbidden();

        $this->as('compliance-admin');
        $this->post("$this->p/compliance/standards/{$s->id}/publish")->assertSessionHasNoErrors();
        $this->get('/')->assertInertia(fn ($page) => $page->where('compliance.compliant.0.short_name', 'GIGW 3.0')->missing('compliance.certified')->etc());

        $verify = AuditLog::where('event', 'compliance.internally_verified')->firstOrFail();
        $this->assertSame('in_progress', $verify->old_values['compliance_status']);
        $this->assertSame('compliant', $verify->new_values['compliance_status']);
        $this->assertNotNull($verify->ip_address);
        $this->assertTrue($s->revisions()->exists());
    }

    public function test_compliant_status_cannot_be_set_by_editing_and_certification_fields_are_ignored(): void
    {
        $s = $this->gigw();
        $this->as('compliance-admin');
        $this->put("$this->p/compliance/standards/{$s->id}", ['compliance_status' => 'compliant'])->assertSessionHasErrors('compliance_status');
        $this->put("$this->p/compliance/standards/{$s->id}", ['certification_status' => 'certified', 'certificate_reference' => 'FAKE-1', 'name' => 'GIGW'])->assertSessionHasNoErrors();
        $s->refresh();
        $this->assertSame('none', $s->certification_status);
        $this->assertNull($s->certificate_reference);
        $this->assertSame('GIGW', $s->name);
    }

    public function test_certification_needs_permission_fresh_2fa_and_a_certificate_and_expires_automatically(): void
    {
        $s = ComplianceStandard::where('key', 'stqc-wqm')->firstOrFail();
        $s->update(['show_in_footer' => true, 'publication_mode' => 'auto']);
        $payload = ['certification_status' => 'certified', 'certificate_reference' => 'STQC/WQ/2027/001', 'certifying_body' => 'STQC Directorate, MeitY',
            'certified_on' => now()->subDay()->toDateString(), 'expires_on' => now()->addYear()->toDateString(), 'approved_by' => 'Registrar, HRI',
            'approval_reference' => 'OO/2027/14', 'confirm' => '1'];

        $this->as('compliance-reviewer');
        $this->post("$this->p/compliance/standards/{$s->id}/certify", $payload)->assertForbidden();

        $this->as('compliance-admin', fresh2fa: false);
        $this->post("$this->p/compliance/standards/{$s->id}/certify", $payload)->assertRedirect(route('admin.reauth'));

        $this->as('compliance-admin');
        $this->post("$this->p/compliance/standards/{$s->id}/certify", $payload)->assertSessionHasErrors('certificate_evidence_id');
        $this->assertSame('none', $s->fresh()->certification_status);

        $ev = $this->certificate();
        $this->post("$this->p/compliance/standards/{$s->id}/certify", [...$payload, 'certificate_evidence_id' => $ev->id, 'confirm' => ''])->assertSessionHasErrors('confirm');
        $this->post("$this->p/compliance/standards/{$s->id}/certify", [...$payload, 'certificate_evidence_id' => $ev->id])->assertSessionHasNoErrors();
        $s->refresh();
        $this->assertSame('certified', $s->certification_status);
        $this->assertSame('Registrar, HRI', $s->certification_approval['approved_by']);
        $this->assertSame($ev->id, $s->certification_approval['evidence_id']);
        $this->assertSame($s->id, $ev->fresh()->standard_id);

        $this->get('/')->assertInertia(fn ($page) => $page->where('compliance.certified.0.certificate_reference', 'STQC/WQ/2027/001')
            ->where('compliance.certified.0.certifying_body', 'STQC Directorate, MeitY')->etc());

        // Past its expiry date it leaves the "Certified" group without anyone republishing.
        $snap = $s->published_snapshot;
        $s->forceFill(['published_snapshot' => [...$snap, 'expires_on' => now()->subDay()->toDateString()], 'expires_on' => now()->subDay()])->saveQuietly();
        \App\Support\ComplianceDisplay::flush();
        $this->get('/')->assertInertia(fn ($page) => $page->where('compliance', [])->etc());
        $this->get("$this->p/compliance")->assertInertia(fn ($page) => $page->where('stats.expired', 1)->etc());
    }

    public function test_internal_fields_never_reach_the_public_site(): void
    {
        $s = $this->gigw();
        $s->update(['internal_remarks' => 'SECRET-REMARK VAPT finding 7 open', 'verification_note' => 'internal-note']);
        app(\App\Services\ComplianceService::class)->publish($s->fresh(), null);
        $html = $this->get('/website-compliance/')->assertOk()->getContent();
        $this->assertStringNotContainsString('SECRET-REMARK', $html);
        $this->assertStringNotContainsString('internal-note', $html);
        $this->assertStringNotContainsString('certification_approval', $html);
        $this->assertStringNotContainsString('certificate_evidence_id', $html);
    }

    public function test_content_administrator_edits_display_fields_only(): void
    {
        $s = $this->gigw();
        $this->as('content-manager');
        $this->get("$this->p/compliance")->assertOk();
        $this->put("$this->p/compliance/standards/{$s->id}", ['short_name' => 'GIGW 3.0 (2023)', 'issuing_authority' => 'Someone else', 'internal_remarks' => 'x'])->assertSessionHasNoErrors();
        $s->refresh();
        $this->assertSame('GIGW 3.0 (2023)', $s->short_name);
        $this->assertStringContainsString('MeitY', $s->issuing_authority);
        $this->assertNull($s->internal_remarks);
        $this->post("$this->p/compliance/standards/{$s->id}/verify", ['note' => 'trying to verify it'])->assertForbidden();
        $this->get("$this->p/compliance/evidence")->assertForbidden();

        // Only publishers may switch a record to automatic publication.
        $this->as('security-admin');
        $this->put("$this->p/compliance/standards/{$s->id}", ['publication_mode' => 'auto'])->assertSessionHasErrors('publication_mode');
    }

    public function test_evidence_is_versioned_private_and_downloads_are_audited(): void
    {
        $s = $this->gigw();
        $this->as('security-admin');
        $this->post("$this->p/compliance/evidence", ['kind' => 'penetration_test', 'title' => 'VAPT 2027', 'standard_id' => $s->id,
            'file' => UploadedFile::fake()->createWithContent('vapt.pdf', "%PDF-1.4\nv1\n%%EOF")])->assertSessionHasNoErrors();
        $v1 = ComplianceEvidence::firstOrFail();
        $this->post("$this->p/compliance/evidence", ['supersedes_id' => $v1->id, 'title' => 'VAPT 2027 (retest)',
            'file' => UploadedFile::fake()->createWithContent('vapt2.pdf', "%PDF-1.4\nv2\n%%EOF")])->assertSessionHasNoErrors();
        $v2 = ComplianceEvidence::latest('id')->firstOrFail();

        $this->assertSame(2, $v2->version);
        $this->assertSame('penetration_test', $v2->kind);
        $this->assertFalse($v1->fresh()->is_current);
        Storage::disk('local')->assertExists($v1->path);
        Storage::disk('local')->assertExists($v2->path);
        $this->assertStringNotContainsString('vapt', $v2->path);

        $this->get("$this->p/compliance/evidence/{$v1->id}/download")->assertOk()->assertDownload('vapt-2027-v1.pdf');
        $this->assertTrue(AuditLog::where('event', 'compliance.evidence_downloaded')->where('auditable_id', $v1->id)->exists());

        // Certificates must be PDF.
        $this->post("$this->p/compliance/evidence", ['kind' => 'certificate', 'title' => 'x', 'file' => UploadedFile::fake()->image('c.png')])->assertSessionHasErrors('file');

        // No public route serves a non-certificate document.
        $this->get('/website-compliance/certificate/gigw-3')->assertNotFound();
    }

    public function test_public_certificate_only_when_explicitly_published(): void
    {
        $s = ComplianceStandard::where('key', 'stqc-wqm')->firstOrFail();
        $this->as('compliance-admin');
        $ev = $this->certificate($s);
        $this->post("$this->p/compliance/standards/{$s->id}/certify", ['certification_status' => 'certified', 'certificate_evidence_id' => $ev->id,
            'certificate_reference' => 'R-1', 'certifying_body' => 'STQC', 'certified_on' => now()->toDateString(), 'approved_by' => 'Director', 'confirm' => '1'])->assertSessionHasNoErrors();
        $this->post("$this->p/compliance/standards/{$s->id}/publish")->assertSessionHasNoErrors();
        $this->get('/website-compliance/certificate/stqc-wqm')->assertNotFound();

        $this->put("$this->p/compliance/standards/{$s->id}", ['certificate_public' => true])->assertSessionHasNoErrors();
        $this->post("$this->p/compliance/standards/{$s->id}/publish")->assertSessionHasNoErrors();
        $this->get('/website-compliance/certificate/stqc-wqm')->assertOk()->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_badge_requires_recorded_authorisation(): void
    {
        $s = $this->gigw();
        Storage::fake('public');
        [$media] = app(\App\Services\MediaService::class)->ingest(UploadedFile::fake()->image('badge.png', 200, 200), ['alt' => 'Badge']);
        $this->as('compliance-admin');
        $this->put("$this->p/compliance/standards/{$s->id}", ['show_badge' => true, 'badge_media_id' => $media->id])->assertSessionHasErrors('badge_authorisation');
        $this->put("$this->p/compliance/standards/{$s->id}", ['show_badge' => true, 'badge_media_id' => $media->id, 'badge_authorisation' => 'Letter STQC/2027/5'])->assertSessionHasNoErrors();
    }

    public function test_requirement_changes_reset_review_and_are_audited(): void
    {
        $r = $this->gigw()->requirements()->firstOrFail();
        $this->as('compliance-reviewer');
        $this->post("$this->p/compliance/requirements/{$r->id}/review")->assertSessionHasNoErrors();
        $this->assertNotNull($r->fresh()->reviewed_at);
        $this->put("$this->p/compliance/requirements/{$r->id}", ['status' => 'gap'])->assertForbidden();

        $this->as('compliance-admin');
        $this->put("$this->p/compliance/requirements/{$r->id}", ['status' => 'gap'])->assertSessionHasNoErrors();
        $this->assertNull($r->fresh()->reviewed_at);
        $log = AuditLog::where('event', 'compliance.requirement_updated')->firstOrFail();
        $this->assertSame(['status' => 'gap'], $log->new_values);
    }

    public function test_admin_pages_render(): void
    {
        $s = $this->gigw();
        $this->as('super-admin');
        $this->get("$this->p/compliance")->assertOk()->assertInertia(fn ($page) => $page->component('Admin/Compliance/Index')->where('stats.compliant', 0)->etc());
        $this->get("$this->p/compliance/standards/{$s->id}")->assertOk()->assertInertia(fn ($page) => $page->component('Admin/Compliance/Edit')->has('requirements.30')->etc());
        $this->get("$this->p/compliance/standards/create")->assertOk();
        $this->get("$this->p/compliance/evidence")->assertOk();
        $this->get("$this->p/compliance/checks")->assertOk();
        $this->as('editor');
        $this->get("$this->p/compliance")->assertForbidden();
    }

    public function test_automated_checks_record_results_without_touching_statuses(): void
    {
        $page = '<!doctype html><html lang="en"><head><title>Harish-Chandra Research Institute</title><meta name="description" content="A research institute in mathematics and physics in Prayagraj."><meta name="viewport" content="width=device-width"><link rel="canonical" href="https://hri.test/"></head>'
            .'<body><a href="#main">Skip</a><main id="main"><h1>HRI</h1><img src="a.png" alt="x"><a href="/missing/">Missing</a></main></body></html>';
        Http::fake([
            'https://hri.test/sitemap.xml' => Http::response('<?xml version="1.0"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>https://hri.test/</loc></url></urlset>'),
            'https://hri.test/robots.txt' => Http::response("Sitemap: https://hri.test/sitemap.xml\n"),
            'https://hri.test/missing/' => Http::response('', 404),
            'https://hri.test/' => Http::response($page, 200, ['Content-Type' => 'text/html', 'Content-Security-Policy' => "default-src 'self'; frame-ancestors 'none'",
                'X-Content-Type-Options' => 'nosniff', 'Referrer-Policy' => 'strict-origin', 'Permissions-Policy' => 'camera=()', 'Strict-Transport-Security' => 'max-age=31536000']),
            'http://hri.test/' => Http::response('', 301, ['Location' => 'https://hri.test/']),
        ]);
        Process::fake(['*' => Process::result('{"advisories":{},"abandoned":{}}')]);

        $results = collect((new ComplianceChecks('https://hri.test'))->run(['availability', 'https', 'headers', 'sitemap', 'html', 'a11y', 'seo', 'links', 'composer_audit']))->keyBy('check');
        $this->assertSame('pass', $results['availability']->status);
        $this->assertSame('pass', $results['https']->status);
        $this->assertSame('pass', $results['headers']->status, $results['headers']->summary);
        $this->assertSame('pass', $results['sitemap']->status, $results['sitemap']->summary);
        $this->assertSame('pass', $results['a11y']->status, json_encode($results['a11y']->details));
        $this->assertSame('pass', $results['seo']->status, json_encode($results['seo']->details));
        $this->assertSame('fail', $results['links']->status);
        $this->assertSame('/missing/', parse_url($results['links']->details['broken'][0]['url'], PHP_URL_PATH));
        $this->assertSame('pass', $results['composer_audit']->status);
        $this->assertSame(9, ComplianceCheckResult::count());
        $this->assertSame(0, ComplianceStandard::where('compliance_status', 'compliant')->count());
    }
}
