<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Support\Emblem;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    private string $p;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolesAndPermissionsSeeder::class, ReferenceDataSeeder::class]);
        config(['hri.enforce_ip_binding' => false]);
        $this->p = '/'.config('hri.admin_prefix');
        Storage::fake('public');
    }

    private function as(string $role): User
    {
        $u = User::create(['name' => $role, 'email' => "$role@hri.res.in", 'password' => 'x']);
        $u->assignRole($role);
        $u->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => time(), 'admin.last_activity' => time()]);

        return $u;
    }

    public function test_content_manager_uploads_emblem_and_it_goes_live(): void
    {
        $this->as('content-manager');
        $this->get("$this->p/branding")->assertOk();
        $this->post("$this->p/branding/emblem", ['file' => UploadedFile::fake()->image('emblem.png', 600, 800), 'alt' => 'HRI emblem'])
            ->assertSessionHasNoErrors()->assertRedirect();

        $e = Emblem::current();
        $this->assertSame('HRI emblem', $e['alt']);
        $this->assertSame(512, $e['height']); // normalised
        Storage::disk('public')->assertExists($e['path']);
        $this->assertStringEndsWith('.png', $e['path']);
        $this->assertTrue(AuditLog::where('event', 'branding.emblem_uploaded')->exists());

        $this->get('/')->assertOk()->assertInertia(fn ($page) => $page->where('site.emblem.url', $e['url'])->where('site.emblem.alt', 'HRI emblem')->etc());
    }

    public function test_svg_and_non_images_are_refused(): void
    {
        $this->as('super-admin');
        $svg = UploadedFile::fake()->createWithContent('e.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->post("$this->p/branding/emblem", ['file' => $svg, 'alt' => 'x emblem'])->assertSessionHasErrors('file');
        $fake = UploadedFile::fake()->createWithContent('e.png', '<?php echo 1;');
        $this->post("$this->p/branding/emblem", ['file' => $fake, 'alt' => 'x emblem'])->assertSessionHasErrors('file');
        $this->assertNull(Emblem::current());
    }

    public function test_restore_previous_and_remove(): void
    {
        $this->as('super-admin');
        $this->post("$this->p/branding/emblem", ['file' => UploadedFile::fake()->image('a.png', 200, 200), 'alt' => 'First emblem']);
        $first = Emblem::current();
        $this->post("$this->p/branding/emblem", ['file' => UploadedFile::fake()->image('b.png', 300, 200), 'alt' => 'Second emblem']);
        $this->assertNotSame($first['path'], Emblem::current()['path']);

        $this->post("$this->p/branding/emblem/restore", ['path' => $first['path']])->assertRedirect();
        $this->assertSame($first['path'], Emblem::current()['path']);
        $this->post("$this->p/branding/emblem/restore", ['path' => '../../.env'])->assertNotFound();

        $this->delete("$this->p/branding/emblem")->assertRedirect();
        $this->assertNull(Emblem::current());
    }

    public function test_roles_without_permission_cannot_manage_emblem(): void
    {
        $this->as('editor');
        $this->get("$this->p/branding")->assertForbidden();
        $this->post("$this->p/branding/emblem", ['file' => UploadedFile::fake()->image('a.png', 200, 200), 'alt' => 'nope emblem'])->assertForbidden();
    }
}
