<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Designation;
use App\Models\Discipline;
use App\Models\Page;
use App\Models\Person;
use App\Models\Redirect;
use App\Models\Talk;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_core_legacy_urls_resolve(): void
    {
        $page = new Page(['path' => '/about/history/', 'title' => 'History', 'sections' => []]);
        $page->status = ContentStatus::Published;
        $page->save();
        foreach (['/', '/about/history/', '/about/history', '/seminars/', '/colloquia/', '/events/', '/news/', '/tenders/', '/tele-directory/',
            '/people/Physics/', '/people/Mathematics/fac/', '/tele-directory-just-prev/', '/academics/physics/alumni/', '/academics/mathematics/activities/', '/academics/physics/publications/', '/sitemap/', '/search?q=ab', '/foundation-day/'] as $u) {
            in_array($u, ['/tele-directory-just-prev/'], true) ? $this->get($u)->assertRedirect('/tele-directory/') : $this->get($u)->assertOk();
        }
        $this->get('/no-such-page/')->assertNotFound();
        $this->get('/phpMyAdmin/')->assertStatus(410);
        foreach (['/help/', '/hyperlinking-policy/', '/accessibility-statement/'] as $u) {
            $this->get($u)->assertOk(); // GIGW 3.0 policy pages are published by the seeder
        }
    }

    public function test_person_profile_at_legacy_url_with_structured_data(): void
    {
        $p = Person::create(['slug' => 'ramanujan', 'first_name' => 'Srinivasa', 'last_name' => 'Ramanujan', 'email' => 'ramanujan@hri.res.in']);
        $p->positions()->create(['discipline_id' => Discipline::where('slug', 'Mathematics')->value('id'), 'designation_id' => Designation::where('name', 'Professor')->value('id')]);
        $this->get('/people/Mathematics/fac/')->assertOk()->assertSee('Srinivasa Ramanujan');
        $r = $this->get('/people/Mathematics/ramanujan/')->assertOk();
        $r->assertSee('"@type":"Person"', false)->assertDontSee('ramanujan@hri.res.in'); // e-mail obfuscated
        $this->get('/people/Mathematics/nobody/')->assertNotFound();
    }

    public function test_redirects_and_gone(): void
    {
        Redirect::create(['from_path' => '/old-page/', 'to_url' => '/about/history/', 'status_code' => 301]);
        Redirect::create(['from_path' => '/removed/', 'to_url' => '/', 'status_code' => 410]);
        $this->get('/old-page/')->assertStatus(301)->assertRedirect('/about/history/');
        $this->get('/removed/')->assertStatus(410);
        $this->assertSame(1, Redirect::where('from_path', '/old-page/')->value('hits'));
    }

    public function test_legacy_assets_served_without_path_traversal(): void
    {
        $dir = storage_path('framework/testing/legacy');
        File::ensureDirectoryExists($dir);
        file_put_contents($dir.'/holidays.pdf', "%PDF-1.4\n");
        file_put_contents(dirname($dir).'/secret.txt', 'secret');
        config(['hri.legacy_assets_path' => $dir]);
        $this->get('/holidays.pdf')->assertOk();
        $this->get('/..%2Fsecret.txt')->assertNotFound();
        $this->get('/includes/db.inc.php')->assertNotFound();
        $this->get('/main.html.php-bak')->assertNotFound();
    }

    public function test_security_headers_and_seo(): void
    {
        $r = $this->get('/');
        foreach (['Content-Security-Policy', 'X-Frame-Options', 'X-Content-Type-Options', 'Referrer-Policy', 'Permissions-Policy'] as $h) {
            $r->assertHeader($h);
        }
        $this->assertStringContainsString("frame-ancestors 'none'", $r->headers->get('Content-Security-Policy'));
        $r->assertSee('<link rel="canonical"', false)->assertSee('application/ld+json', false);
        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow');
    }

    public function test_upcoming_talks_listed_and_unpublished_hidden(): void
    {
        $t = new Talk(['title' => 'Modular forms and L-functions', 'speaker' => 'A. Speaker', 'category' => 'seminar', 'talk_date' => now()->addDays(2)]);
        $t->status = ContentStatus::Published;
        $t->save();
        Talk::create(['title' => 'Secret draft talk', 'speaker' => 'B', 'category' => 'seminar', 'talk_date' => now()->addDay()]);
        $this->get('/seminars/')->assertSee('Modular forms and L-functions')->assertDontSee('Secret draft talk');
        $this->get('/search?q=modular')->assertSee('Modular forms');
    }

    public function test_production_error_pages_do_not_leak_details(): void
    {
        config(['app.debug' => false]);
        Route::get('/boom-test', fn () => throw new \RuntimeException('DB password is hunter2'));
        $this->get('/boom-test')->assertStatus(500)->assertDontSee('hunter2')->assertDontSee('RuntimeException');
    }
}
