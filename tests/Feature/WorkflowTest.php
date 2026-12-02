<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Page;
use App\Models\User;
use App\Services\WorkflowService;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    private string $p;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        config(['hri.enforce_ip_binding' => false]);
        $this->p = '/'.config('hri.admin_prefix');
    }

    private function as(string $role): User
    {
        $u = User::create(['name' => $role, 'email' => "$role@hri.res.in", 'password' => 'x']);
        $u->assignRole($role);
        $u->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => time(), 'admin.last_activity' => time()]);

        return $u;
    }

    public function test_full_editorial_workflow_with_separation_of_duties(): void
    {
        $editor = $this->as('editor');
        $this->post($this->p.'/content/pages', [
            'title' => 'Library hours', 'path' => '/about/facilities/library/hours', 'locale' => 'en', 'layout' => 'standard',
            'sections' => [['type' => 'rich_text', 'data' => ['html' => '<p>Open <script>alert(1)</script>daily</p><a href="javascript:alert(1)">x</a>']]],
        ])->assertSessionHasNoErrors();
        $page = Page::firstOrFail();
        $this->assertSame('/about/facilities/library/hours/', $page->path);
        $this->assertStringNotContainsString('script', $page->sections[0]['data']['html']);
        $this->assertStringNotContainsString('javascript:', $page->sections[0]['data']['html']);
        $this->get('/about/facilities/library/hours/')->assertNotFound(); // drafts are not public

        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'publish'])->assertForbidden();
        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'submit'])->assertSessionHasNoErrors();

        $this->as('reviewer');
        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'start_review']);
        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'reject'])->assertSessionHasErrors('comment');
        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'approve'])->assertSessionHasNoErrors();
        $this->assertSame(ContentStatus::Approved, $page->fresh()->status);

        $this->as('content-manager');
        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'publish'])->assertSessionHasNoErrors();
        $this->get('/about/facilities/library/hours/')->assertOk();
        $this->assertDatabaseHas('review_comments', ['action' => 'approve']);
        $this->assertDatabaseHas('audit_logs', ['event' => 'content.publish']);
    }

    public function test_author_cannot_approve_own_content(): void
    {
        $u = $this->as('content-manager');
        $page = new Page(['title' => 'X', 'path' => '/x/', 'sections' => []]);
        $page->owner_id = $u->id;
        $page->status = ContentStatus::UnderReview;
        $page->save();
        $this->post($this->p."/content/pages/{$page->id}/workflow", ['action' => 'approve'])->assertForbidden();
    }

    public function test_scheduled_content_is_hidden_until_due_and_rollback_creates_draft(): void
    {
        $this->as('content-manager');
        $page = new Page(['title' => 'Old', 'path' => '/sched/', 'sections' => [], 'publish_at' => now()->addDay()]);
        $page->status = ContentStatus::Published;
        $page->save();
        $this->get('/sched/')->assertNotFound();
        $this->travel(2)->days();
        $this->get('/sched/')->assertOk();

        $wf = app(WorkflowService::class);
        $rev = $wf->snapshot($page, null, 'v1');
        $page->update(['title' => 'New']);
        $this->post($this->p."/content/pages/{$page->id}/revisions/{$rev->id}/restore")->assertSessionHasNoErrors();
        $this->assertSame('Old', $page->fresh()->title);
        $this->assertSame(ContentStatus::Draft, $page->fresh()->status);
    }

    public function test_unknown_section_types_and_unsafe_links_are_rejected(): void
    {
        $this->as('editor');
        $this->post($this->p.'/content/pages', ['title' => 'T', 'path' => '/t/', 'locale' => 'en', 'layout' => 'standard',
            'sections' => [['type' => 'php_code', 'data' => []]]])->assertSessionHasErrors('sections.0.type');
        $this->post($this->p.'/content/pages', ['title' => 'T', 'path' => '/t/', 'locale' => 'en', 'layout' => 'standard',
            'sections' => [['type' => 'link_list', 'data' => ['items' => [['label' => 'a', 'url' => 'javascript:alert(1)']]]]]])->assertSessionHasErrors();
        $this->assertDatabaseCount('pages', 0);
    }
}
