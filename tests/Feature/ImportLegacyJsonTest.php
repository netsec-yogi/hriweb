<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Meeting;
use App\Models\NewsItem;
use App\Models\Person;
use App\Models\Talk;
use App\Models\Tender;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportLegacyJsonTest extends TestCase
{
    use RefreshDatabase;

    public function test_imports_live_site_snapshot_idempotently(): void
    {
        $this->seed(ReferenceDataSeeder::class);
        Storage::fake('public');
        $dir = base_path('tests/Fixtures/legacy-scrape');

        $this->artisan('hri:import-legacy-json', ['dir' => $dir])->assertSuccessful();
        $this->artisan('hri:import-legacy-json', ['dir' => $dir])->assertSuccessful(); // re-run: no duplicates

        $aditi = Person::where('slug', 'aditi')->firstOrFail();
        $this->assertSame(['Aditi', 'Sen', 'De'], [$aditi->first_name, $aditi->middle_name, $aditi->last_name]);
        $this->assertSame('217', $aditi->room_no);
        $this->assertSame('/storage/people/Physics/aditi.jpg', $aditi->photo_path);
        Storage::disk('public')->assertExists('people/Physics/aditi.jpg');
        $this->assertSame(1, $aditi->positions()->count());
        $this->assertSame('1401.3208', $aditi->publications()->first()->arxiv_id);
        $this->assertSame('to_appear', $aditi->publications()->first()->kind);

        $giri = Person::where('slug', 'giridurgam')->firstOrFail();
        $this->assertSame('+91-532-227 4341', $giri->phone_office);
        $this->assertSame('staff', $giri->positions()->first()->designation->group);

        $this->assertSame(2, Person::where('slug', 'like', 'alumni-%')->count());
        $this->assertSame('Md. Faruk', Person::where('slug', 'alumni-md-faruk-abdulla')->value('first_name'));
        $this->assertSame(1, NewsItem::where('kind', 'news')->count());
        $this->assertSame('2026-12-06', NewsItem::where('kind', 'news')->first()->news_date->toDateString());
        $this->assertSame(1, NewsItem::where('kind', 'award')->count());
        $this->assertSame(ContentStatus::Published, Meeting::firstOrFail()->status);
        $this->assertSame('2026-10-01', Meeting::firstOrFail()->start_date->toDateString());
        $this->assertSame(1, Talk::count());
        $this->assertSame(1, Meeting::count());
        $this->assertSame(0, NewsItem::where('is_archived', true)->count()); // archive duplicate of current news skipped
        $tender = Tender::firstOrFail();
        $this->assertTrue($tender->is_archived);
        $this->assertSame('2026-11-17 11:00', $tender->submission_deadline->format('Y-m-d H:i'));

        // Imported records appear at their legacy URLs.
        $this->get('/people/Physics/aditi')->assertOk();
        $this->get('/people/Physics/fac/')->assertOk()->assertSee('Aditi');
        $this->get('/people/Administration/')->assertOk();
        $this->get('/academics/physics/alumni/')->assertOk()->assertSee('Sourov');
        $this->get('/tele-directory/')->assertOk()->assertSee('4341');
        $this->get('/archives/?tenders')->assertRedirect('/tenders/?show=archive');
        $this->get('/tenders/?show=archive')->assertOk()->assertSee('Repainting');
        $this->get('/awards/')->assertOk()->assertSee('Oskar Klein');
    }

    public function test_dry_run_writes_nothing(): void
    {
        $this->seed(ReferenceDataSeeder::class);
        $this->artisan('hri:import-legacy-json', ['dir' => base_path('tests/Fixtures/legacy-scrape'), '--dry-run' => true])->assertSuccessful();
        $this->assertSame(0, Person::count());
    }
}
