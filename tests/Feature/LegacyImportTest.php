<?php

namespace Tests\Feature;

use App\Models\NewsItem;
use App\Models\Person;
use App\Models\Publication;
use App\Models\Talk;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Runs the importer against an in-memory fixture of the legacy schema (column names from OLD_code). */
class LegacyImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['database.connections.legacy' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        $l = DB::connection('legacy');
        foreach ([
            'CREATE TABLE discipline (discipline_id INT, discipline_name TEXT, discipline_name_hi TEXT)',
            'CREATE TABLE designation (designation_id INT, designation_name TEXT, designation_name_hi TEXT, designation_rank INT, designation_parent INT)',
            'CREATE TABLE affiliation (aff_id INT, aff_name TEXT, aff_name_hi TEXT, aff_acronym TEXT, place TEXT, country TEXT)',
            'CREATE TABLE people (id INT, first_name TEXT, middle_name TEXT, last_name TEXT, first_name_hi TEXT, middle_name_hi TEXT, last_name_hi TEXT, gender TEXT, email TEXT, email2 TEXT, phone_off1 TEXT, phone_off2 TEXT, phone_res1 TEXT, room_no TEXT, personal_site TEXT, research_area TEXT, interest_area TEXT)',
            'CREATE TABLE people_status (people_id INT, discipline_id INT, designation_id INT, subgp_id INT, current_aff_id INT, start_date TEXT, till_date TEXT, start_year INT, till_year INT, current_status TEXT)',
            'CREATE TABLE publications (publication_id INT, pub_title TEXT, journal_name TEXT, link_url TEXT, arxiv_url TEXT, arxiv_id TEXT, preprint_pub TEXT, nat_intl TEXT, journal_book_conf_proc TEXT, pub_year INT)',
            'CREATE TABLE pub_authors_link (publication_id INT, author_hri INT, author_others TEXT, discipline_id INT, top5 TEXT, author_belong_hri TEXT)',
            'CREATE TABLE news (news_id INT, news_title TEXT, news_content TEXT, news_content2 TEXT, news_date TEXT, url TEXT, current_archive TEXT, awards_other TEXT)',
            'CREATE TABLE tenders (tender_id INT, ref_no TEXT, tender_category TEXT, tender_content TEXT, file_path TEXT, tender_sub_date TEXT, tender_sub_time TEXT, tender_open_date TEXT, tender_open_time TEXT, tender_ext_sub_date TEXT, tender_ext_sub_time TEXT, current_archive TEXT, visibility TEXT)',
            'CREATE TABLE meetings (id INT, meeting_name TEXT, meeting_name_hi TEXT, school_workshop_conf_meeting TEXT, national_international TEXT, description TEXT, meeting_url TEXT, start_date TEXT, end_date TEXT)',
            'CREATE TABLE meetings_discipline_subgp (meeting_id INT, discipline_id INT)',
            'CREATE TABLE talks (talk_id INT, talk_title TEXT, talk_title_hi TEXT, talk_date TEXT, talk_time TEXT, tentative_period TEXT)',
            'CREATE TABLE talks_speaker_affiliation (talk_id INT, speaker_id INT, aff_id INT)',
            'CREATE TABLE speakers (speaker_id INT, first_name TEXT, middle_name TEXT, last_name TEXT)',
            'CREATE TABLE talk_category_discipline_subgps (talk_id INT, talk_category_id INT, discipline_id INT, subgp_id INT)',
        ] as $sql) {
            $l->statement($sql);
        }
        $l->insert("INSERT INTO discipline VALUES (1,'Mathematics','गणित'),(2,'Physics','भौतिकी')");
        $l->insert("INSERT INTO designation VALUES (7,'Professor',NULL,20,NULL),(9,'Post Doctoral Fellow',NULL,70,NULL)");
        $l->insert("INSERT INTO affiliation VALUES (3,'TIFR Mumbai',NULL,'TIFR','Mumbai','India')");
        $l->insert("INSERT INTO people VALUES (11,'Asha',NULL,'Rao',NULL,NULL,NULL,'F','asharao@hri.res.in',NULL,'2274 123',NULL,'9999999999','201','javascript:alert(1)','<b>Number theory</b>',NULL)");
        $l->insert("INSERT INTO people_status VALUES (11,1,7,NULL,NULL,'2010-01-01',NULL,NULL,NULL,'yes')");
        $l->insert("INSERT INTO publications VALUES (5,'On &quot;zeta&quot; values','J. Number Theory','https://doi.org/x',NULL,'2101.00001','published','international',NULL,2021)");
        $l->insert("INSERT INTO pub_authors_link VALUES (5,11,'B. Coauthor',1,'yes','yes')");
        $l->insert("INSERT INTO news VALUES (1,'HRI wins award','<p onclick=\"x()\">Great</p>',NULL,'2025-03-01',NULL,'current','award')");
        $l->insert("INSERT INTO tenders VALUES (1,'HRI/2025/1','Works','<p>Roof</p>','tenders/roof.pdf','2025-04-01','15:00','2025-04-02','11:00',NULL,NULL,'archive','yes')");
        $l->insert("INSERT INTO meetings VALUES (1,'School on L-functions',NULL,'School','international',NULL,'https://example.org','2025-02-01','2025-02-10')");
        $l->insert('INSERT INTO meetings_discipline_subgp VALUES (1,1)');
        $l->insert("INSERT INTO talks VALUES (100,'Modularity lifting',NULL,'2025-05-05','4 PM',NULL)");
        $l->insert('INSERT INTO talks_speaker_affiliation VALUES (100,50,3)');
        $l->insert("INSERT INTO speakers VALUES (50,'C.',NULL,'Speaker')");
        $l->insert('INSERT INTO talk_category_discipline_subgps VALUES (100,2,1,NULL)');
    }

    public function test_import_is_complete_sanitised_and_idempotent(): void
    {
        $this->artisan('hri:import-legacy-db')->assertSuccessful();
        $this->artisan('hri:import-legacy-db')->assertSuccessful(); // re-run: no duplicates

        $p = Person::where('legacy_id', 11)->firstOrFail();
        $this->assertSame('asharao', $p->slug); // legacy profile URL preserved
        $this->assertNull($p->personal_site);    // unsafe URL dropped
        $this->assertSame('Number theory', $p->research_area);
        $this->assertSame(1, Person::count());
        $this->assertTrue($p->currentPositions()->exists());

        $pub = Publication::firstOrFail();
        $this->assertSame('On "zeta" values', $pub->title);
        $this->assertTrue((bool) $pub->people()->first()->pivot->is_top5);

        $news = NewsItem::firstOrFail();
        $this->assertSame('award', $news->kind);
        $this->assertStringNotContainsString('onclick', $news->body);

        $talk = Talk::firstOrFail();
        $this->assertSame('colloquium', $talk->category);
        $this->assertSame('C. Speaker', $talk->speaker);
        $this->assertSame(1, Talk::count());

        $this->get('/people/Mathematics/asharao/')->assertOk()->assertSee('zeta')->assertSee('J. Number Theory');
    }

    public function test_dry_run_writes_nothing(): void
    {
        $this->artisan('hri:import-legacy-db --dry-run')->expectsOutputToContain('Dry run')->assertSuccessful();
        $this->assertSame(0, Person::count());
    }
}
