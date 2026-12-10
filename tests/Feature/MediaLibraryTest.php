<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Designation;
use App\Models\Discipline;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\MediaCategory;
use App\Models\MediaUsage;
use App\Models\NewsItem;
use App\Models\Page;
use App\Models\Person;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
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
        Storage::fake('local');
    }

    private function as(string $role): User
    {
        $u = User::create(['name' => $role, 'email' => "$role@hri.res.in", 'password' => 'x']);
        $u->assignRole($role);
        $u->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();
        $this->actingAs($u)->withSession(['auth.2fa_passed_for' => $u->id, 'auth.2fa_confirmed_at' => time(), 'admin.last_activity' => time()]);

        return $u;
    }

    /** A real JPEG with an EXIF block (incl. a GPS tag marker) to prove metadata is stripped. */
    private function jpeg(int $w = 1800, int $h = 1200, string $name = 'photo.jpg', array $rgb = [200, 40, 40]): UploadedFile
    {
        $img = imagecreatetruecolor($w, $h);
        imagefill($img, 0, 0, imagecolorallocate($img, ...$rgb));
        ob_start();
        imagejpeg($img, null, 90);
        $jpg = ob_get_clean();
        $exif = "Exif\0\0MM\0*\0\0\0\x08GPSLatitude-SECRET-LOCATION";
        $jpg = substr($jpg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpg, 2);

        return UploadedFile::fake()->createWithContent($name, $jpg);
    }

    private function upload(array $files, array $extra = []): TestResponse
    {
        return $this->postJson("$this->p/media", ['files' => $files] + $extra);
    }

    public function test_upload_validates_reencodes_strips_metadata_and_builds_responsive_variants(): void
    {
        $this->as('editor');
        $r = $this->upload([$this->jpeg()], ['meta' => [['alt' => 'Main building at dusk', 'credit' => '© HRI']]])->assertOk();
        $m = Media::findOrFail($r->json('data.0.id'));

        $this->assertSame([1800, 1200], [$m->width, $m->height]);
        // Compared as a set: MySQL's JSON type does not preserve object key order (the app always sorts variants by width).
        $this->assertEqualsCanonicalizing(['thumb', 'small', 'medium', 'large', 'full', 'square'], array_keys($m->variants));
        foreach ($m->variants as $v) {
            $this->assertEqualsCanonicalizing(['jpg', 'webp'], array_keys($v['files']));
            foreach ($v['files'] as $path) {
                Storage::disk('public')->assertExists($path);
                $this->assertStringNotContainsString('photo', $path);                // generated names only
                $this->assertStringNotContainsString('SECRET', Storage::disk('public')->get($path)); // metadata stripped
            }
        }
        Storage::disk('local')->assertExists($m->master_path);
        $this->assertStringNotContainsString('SECRET', Storage::disk('local')->get($m->master_path));
        $this->assertSame($m->uploaded_by, User::where('email', 'editor@hri.res.in')->value('id'));
        $p = $m->present();
        $this->assertStringContainsString('320w', $p['webp']);
        $this->assertSame('Main building at dusk', $p['alt']);
    }

    public function test_dangerous_or_invalid_files_are_rejected(): void
    {
        $this->as('editor');
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>');
        $this->upload([$svg])->assertStatus(422);
        $php = UploadedFile::fake()->createWithContent('shell.jpg', "\xFF\xD8\xFF<?php system(\$_GET['c']); ?>");
        $this->upload([$php])->assertStatus(422);
        $tiny = $this->jpeg(8, 8, 'tiny.jpg');
        $this->upload([$tiny])->assertStatus(422);
        $this->assertSame(0, Media::count());
    }

    public function test_duplicates_are_detected_and_alt_text_can_be_required(): void
    {
        $this->as('editor');
        $file = $this->jpeg();
        $first = $this->upload([$file], ['meta' => [['alt' => 'A']]])->json('data.0.id');
        $again = $this->upload([$this->jpeg()])->assertOk();
        $this->assertSame($first, $again->json('data.0.id'));
        $this->assertTrue($again->json('data.0.duplicate'));
        $this->assertSame(1, Media::count());

        $this->upload([$this->jpeg(400, 400, 'b.jpg', [0, 0, 255])], ['require_alt' => true])->assertStatus(422)->assertJsonValidationErrors('meta.0.alt');
        $this->upload([$this->jpeg(400, 400, 'b.jpg', [0, 0, 255])], ['require_alt' => true, 'meta' => [['is_decorative' => true]]])->assertOk();
    }

    public function test_content_uses_media_ids_usage_is_tracked_and_deletion_of_used_images_is_blocked(): void
    {
        $this->as('content-manager');
        $id = $this->upload([$this->jpeg()], ['meta' => [['alt' => 'Portrait of Prof. Ramanujan']]])->json('data.0.id');
        $person = Person::create(['slug' => 'ramanujan', 'first_name' => 'Srinivasa', 'last_name' => 'Ramanujan']);
        $person->positions()->create(['discipline_id' => Discipline::where('slug', 'Mathematics')->value('id'), 'designation_id' => Designation::where('name', 'Professor')->value('id')]);

        $this->put("$this->p/content/people/$person->id", ['first_name' => 'Srinivasa', 'last_name' => 'Ramanujan', 'slug' => 'ramanujan', 'photo_media_id' => $id, 'is_public' => true])
            ->assertSessionHasNoErrors();
        $this->assertSame($id, $person->fresh()->photo_media_id);
        $this->assertSame(['Photograph'], MediaUsage::where('media_id', $id)->pluck('field')->all());

        // Usage report and guarded delete
        $this->get("$this->p/media/$id")->assertOk()->assertInertia(fn ($pg) => $pg->where('usages.0.type', 'Person')->where('usages.0.title', 'Srinivasa Ramanujan')->etc());
        $this->delete("$this->p/media/$id")->assertRedirect();
        $this->assertNotNull(Media::find($id));

        // Public profile renders responsive sources from the library
        $this->get('/people/Mathematics/ramanujan')->assertOk()
            ->assertInertia(fn ($pg) => $pg->where('person.photo.id', $id)->where('person.photo.alt', 'Portrait of Prof. Ramanujan')->etc());

        // Removing it from the profile frees it for deletion
        $this->put("$this->p/content/people/$person->id", ['first_name' => 'Srinivasa', 'last_name' => 'Ramanujan', 'slug' => 'ramanujan', 'photo_media_id' => null, 'is_public' => true]);
        $this->assertSame(0, MediaUsage::where('media_id', $id)->count());
        $this->delete("$this->p/media/$id")->assertRedirect("$this->p/media");
        $this->assertNull(Media::find($id));
    }

    public function test_replace_keeps_identity_and_updates_every_page(): void
    {
        $this->as('content-manager');
        $id = $this->upload([$this->jpeg()], ['meta' => [['alt' => 'Old photo']]])->json('data.0.id');
        $news = new NewsItem(['slug' => 'n1', 'title' => 'Prize', 'news_date' => '2026-12-01', 'image_media_id' => $id]);
        $news->status = ContentStatus::Published;
        $news->save();
        $oldFiles = collect(Media::find($id)->variants)->flatMap(fn ($v) => array_values($v['files']));
        $oldSrc = Media::find($id)->present()['src'];

        $this->post("$this->p/media/$id/replace", ['file' => $this->jpeg(1200, 900, 'new.jpg', [10, 120, 10])])->assertSessionHasNoErrors();
        $m = Media::find($id);
        $this->assertSame([1200, 900], [$m->width, $m->height]);
        $this->assertNotSame($oldSrc, $m->present()['src']);
        $oldFiles->each(fn ($f) => Storage::disk('public')->assertMissing($f)); // no orphans, no stale files
        $this->get('/news/n1')->assertOk()->assertInertia(fn ($pg) => $pg->where('item.image.src', $m->present()['src'])->etc());
    }

    public function test_crop_and_focal_point_regenerate_sizes_from_the_master(): void
    {
        $this->as('editor');
        $id = $this->upload([$this->jpeg(2000, 1000)], ['meta' => [['alt' => 'Wide']]])->json('data.0.id');
        $this->putJson("$this->p/media/$id", ['crop' => ['x' => 25, 'y' => 0, 'w' => 50, 'h' => 100, 'rotate' => 0], 'focal_x' => 30, 'focal_y' => 40])->assertOk();
        $m = Media::find($id);
        $this->assertSame([1000, 1000], [$m->width, $m->height]);
        $this->assertSame(30, $m->focal_x);
        $this->putJson("$this->p/media/$id", ['crop' => ['x' => 0, 'y' => 0, 'w' => 100, 'h' => 100, 'rotate' => 90]])->assertOk();
        $this->assertSame([1000, 2000], [Media::find($id)->width, Media::find($id)->height]); // re-cropped losslessly from master
        $this->putJson("$this->p/media/$id", ['crop' => ['x' => 60, 'y' => 0, 'w' => 50, 'h' => 100]])->assertStatus(422);
    }

    public function test_page_sections_and_rich_text_reference_library_images_only(): void
    {
        $this->as('content-manager');
        $id = $this->upload([$this->jpeg()], ['meta' => [['alt' => 'Campus lawn']]])->json('data.0.id');
        $uuid = Media::find($id)->uuid;
        $noAlt = $this->upload([$this->jpeg(500, 500, 'x.jpg', [1, 2, 3])])->json('data.0.id');
        $base = ['title' => 'Campus', 'path' => '/campus-life/', 'locale' => 'en', 'layout' => 'standard'];

        // External image URLs are refused in image fields and in rich text
        $this->post("$this->p/content/pages", $base + ['sections' => [['type' => 'image', 'data' => ['src' => 'https://evil.example/x.jpg']]]])->assertSessionHasErrors('sections.0.data.src');
        $this->post("$this->p/content/pages", $base + ['sections' => [['type' => 'rich_text', 'data' => ['html' => '<p><img src="https://evil.example/t.gif" alt=""></p>']]]])->assertSessionHasErrors('sections.0.data.html');
        // Images without alt text cannot be placed
        $this->post("$this->p/content/pages", $base + ['sections' => [['type' => 'image', 'data' => ['src' => $noAlt]]]])->assertSessionHasErrors('sections.0.data.src');

        $this->post("$this->p/content/pages", $base + ['sections' => [
            ['type' => 'hero', 'data' => ['heading' => 'Life at HRI', 'image' => $id]],
            ['type' => 'gallery', 'data' => ['items' => [['media' => $id, 'caption' => 'Spring']]]],
            ['type' => 'rich_text', 'data' => ['html' => '<p>Text</p><img src="/media/'.$uuid.'/medium" alt="Lawn in spring">']],
        ]])->assertSessionHasNoErrors();
        $page = Page::where('path', '/campus-life/')->firstOrFail();
        $this->assertSame(3, MediaUsage::where('media_id', $id)->count());
        $page->status = ContentStatus::Published;
        $page->save();

        $res = $this->get('/campus-life/')->assertOk();
        $res->assertInertia(fn ($pg) => $pg->where('sections.0.data.image_media.id', $id)
            ->where('sections.1.data.items.0.caption', 'Spring')->where('sections.1.data.items.0.alt', 'Campus lawn')->etc());
        $html = $res->viewData('page')['props']['sections'][2]['data']['html'];
        $this->assertStringContainsString('<picture><source type="image/webp"', $html);
        $this->assertStringContainsString('alt="Lawn in spring"', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('/storage/media/', $html);

        // Stable address redirects to the current file
        $this->get("/media/$uuid/medium")->assertRedirect();
    }

    public function test_galleries_resource_and_public_pages(): void
    {
        $this->as('content-manager');
        $ids = collect([[1, 2, 3], [4, 5, 6]])->map(fn ($c, $i) => $this->upload([$this->jpeg(800, 600, "g$i.jpg", $c)], ['meta' => [['alt' => "Photo $i"]]])->json('data.0.id'));
        $this->post("$this->p/content/galleries", ['title' => 'Foundation Day 2026', 'slug' => 'foundation-day-2026',
            'items' => [['media' => $ids[1], 'caption' => 'Second first'], ['media' => $ids[0]]]])->assertSessionHasNoErrors();
        $g = Gallery::firstOrFail();
        $this->assertSame([$ids[1], $ids[0]], array_column($g->items, 'media'));
        $g->status = ContentStatus::Published;
        $g->save();
        $this->get('/gallery/')->assertOk()->assertSee('Foundation Day 2026');
        $this->get('/gallery/foundation-day-2026/')->assertOk()->assertInertia(fn ($pg) => $pg->where('gallery.items.0.caption', 'Second first')->where('gallery.items.1.alt', 'Photo 0')->etc());
    }

    public function test_private_images_are_admin_only_and_cannot_be_published(): void
    {
        $this->as('content-manager');
        $id = $this->upload([$this->jpeg()], ['meta' => [['alt' => 'Draft floor plan']], 'is_private' => true])->json('data.0.id');
        $m = Media::find($id);
        $this->assertTrue($m->is_private);
        foreach ($m->variants as $v) {
            Storage::disk('local')->assertExists($v['files']['jpg']);
            Storage::disk('public')->assertMissing($v['files']['jpg']);
        }
        $this->get($m->present()['src'])->assertOk(); // admin can view
        $this->post("$this->p/content/news", ['title' => 'X', 'kind' => 'news', 'locale' => 'en', 'news_date' => '2026-12-01', 'image_media_id' => $id])->assertSessionHasErrors('image_media_id');
        $this->get('/media/'.$m->uuid.'/large')->assertNotFound();

        auth()->logout();
        $this->flushSession();
        $res = $this->get($m->present()['src']); // anonymous: never served (sent to the admin sign-in)
        $this->assertNotSame(200, $res->getStatusCode());
        $this->assertStringNotContainsString('image/', (string) $res->headers->get('Content-Type'));
    }

    public function test_library_search_filters_bulk_and_categories(): void
    {
        $this->as('content-manager');
        $a = $this->upload([$this->jpeg(400, 300, 'lawn.jpg', [1, 1, 1])], ['meta' => [['alt' => 'Lawn', 'title' => 'Campus lawn']]])->json('data.0.id');
        $b = $this->upload([$this->jpeg(400, 300, 'x.jpg', [9, 9, 9])])->json('data.0.id');
        $this->getJson("$this->p/media?q=lawn")->assertOk()->assertJsonPath('total', 1)->assertJsonPath('data.0.id', $a);
        $this->getJson("$this->p/media?alt=missing")->assertJsonPath('data.0.id', $b);

        $this->post("$this->p/media/categories", ['name' => 'Alumni reunion'])->assertSessionHasNoErrors();
        $cat = MediaCategory::where('slug', 'alumni-reunion')->value('id');
        $this->post("$this->p/media/bulk", ['ids' => [$a, $b], 'action' => 'category', 'category_id' => $cat]);
        $this->post("$this->p/media/bulk", ['ids' => [$a], 'action' => 'tag', 'tag' => 'reunion-2026']);
        $this->getJson("$this->p/media?category=$cat")->assertJsonPath('total', 2);
        $this->getJson("$this->p/media?tag=reunion-2026")->assertJsonPath('total', 1);
        $this->delete("$this->p/media/categories/$cat")->assertSessionHas('error'); // not empty
        $this->post("$this->p/media/bulk", ['ids' => [$a, $b], 'action' => 'delete']);
        $this->assertSame(0, Media::count());
    }

    public function test_permissions(): void
    {
        $this->as('reviewer');
        $this->get("$this->p/media")->assertForbidden();
        $this->upload([$this->jpeg()])->assertForbidden();
    }

    public function test_migration_command_moves_existing_images_into_the_library(): void
    {
        $root = sys_get_temp_dir().'/hri-legacy-'.uniqid();
        mkdir("$root/people/images/Physics", 0777, true);
        mkdir("$root/photos", 0777, true);
        mkdir("$root/about", 0777, true);
        file_put_contents("$root/people/images/Physics/aditi.jpg", $this->jpeg(600, 750)->get());
        file_put_contents("$root/photos/hri-1.jpg", $this->jpeg(900, 600, 'c.jpg', [0, 90, 0])->get());
        file_put_contents("$root/about/lab.jpg", $this->jpeg(500, 400, 'd.jpg', [90, 0, 90])->get());

        $p = Person::create(['slug' => 'aditi', 'first_name' => 'Aditi', 'last_name' => 'Sen De', 'photo_path' => '/storage/people/Physics/aditi.jpg']);
        $page = new Page(['path' => '/about/facilities/', 'title' => 'Facilities', 'sections' => [
            ['id' => 'abcd1', 'type' => 'legacy_html', 'visible' => true, 'data' => ['html' => '<p>Lab</p><img src="../lab.jpg" alt="Physics laboratory" width="400"><img src="https://elsewhere.example/a.png">']],
        ]]);
        $page->status = ContentStatus::Published;
        $page->save();

        $this->artisan('hri:media-migrate', ['--source' => $root])->assertSuccessful();

        $p->refresh();
        $this->assertNotNull($p->photo_media_id);
        $photo = Media::find($p->photo_media_id);
        $this->assertSame('/people/images/Physics/aditi.jpg', $photo->legacy_path);
        $this->assertSame('Photograph of Aditi Sen De', $photo->alt);
        $this->assertSame([600, 750], [$photo->width, $photo->height]); // original from the legacy site
        $this->assertSame('campus', Media::where('legacy_path', '/photos/hri-1.jpg')->first()->category->slug);
        $lab = Media::where('legacy_path', '/about/lab.jpg')->firstOrFail();
        $html = $page->fresh()->sections[0]['data']['html'];
        $this->assertStringContainsString('<img src="/media/'.$lab->uuid.'/small" alt="Physics laboratory">', $html);
        $this->assertStringContainsString('elsewhere.example', $html); // external image reported, left in place
        $this->assertTrue(MediaUsage::where('media_id', $lab->id)->exists());

        // Re-running is idempotent
        $count = Media::count();
        $this->artisan('hri:media-migrate', ['--source' => $root])->assertSuccessful();
        $this->assertSame($count, Media::count());

        // Old URL keeps working once the legacy file is retired
        config(['hri.legacy_assets_path' => $root]);
        unlink("$root/photos/hri-1.jpg");
        $this->get('/photos/hri-1.jpg')->assertRedirect();

        $this->artisan('hri:media-migrate', ['--verify' => true])->assertSuccessful();
    }
}
