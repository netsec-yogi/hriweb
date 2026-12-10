<?php

namespace Tests\Feature;

use App\Models\Page;
use Database\Seeders\LegacyPagesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegacyUrlTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_restores_legacy_html_pages_from_bundled_source(): void
    {
        $this->get('/registrar.html')->assertNotFound();
        $this->seed(LegacyPagesSeeder::class);

        $this->get('/registrar.html')->assertOk()->assertSee('Registrar');
        $this->get('/registrar-hi.html')->assertOk();
        $this->get('/contact/')->assertOk();
        $this->get('/about/facilities/library/')->assertOk();
        $this->get('/about/facilities/cc/')->assertOk();
    }

    public function test_seeder_never_overwrites_edited_pages(): void
    {
        $this->seed(LegacyPagesSeeder::class);
        $page = Page::where('path', '/registrar.html')->firstOrFail();
        $page->forceFill(['title' => 'Registrar (edited)', 'updated_at' => now()->addHour()])->save();
        $this->seed(LegacyPagesSeeder::class);
        $this->assertSame('Registrar (edited)', $page->fresh()->title);
    }

    public function test_old_server_paths_redirect_with_path_and_query(): void
    {
        config(['hri.legacy_origin' => 'https://old.example.org']);
        $this->get('/~tenders/etenders/e-tenders.html?x=1')->assertStatus(301)
            ->assertRedirect('https://old.example.org/~tenders/etenders/e-tenders.html?x=1');
        $this->get('/recapp/')->assertStatus(301); // trailing slash kept by real servers (checked with curl); the test client strips it
        $this->get('/no-such-page.html')->assertNotFound(); // unknown pages are not sent anywhere
    }

    public function test_no_redirect_loop_when_origin_is_this_host(): void
    {
        config(['hri.legacy_origin' => 'http://localhost']);
        $this->get('/~tenders/x.html')->assertNotFound();
    }

    public function test_audit_command_passes_after_seeding(): void
    {
        $this->seed(LegacyPagesSeeder::class);
        $this->artisan('hri:legacy-url-audit')->assertSuccessful();
    }
}
