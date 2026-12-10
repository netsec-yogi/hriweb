<?php

namespace Tests\Feature;

use App\Enums\ContentStatus;
use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FixLegacyContentTest extends TestCase
{
    use RefreshDatabase;

    private function page(string $path, string $title, string $html): Page
    {
        $p = new Page(['path' => $path, 'title' => $title, 'layout' => 'standard',
            'sections' => [['id' => 'legacy', 'type' => 'legacy_html', 'visible' => true, 'data' => ['html' => $html]]]]);
        $p->forceFill(['status' => ContentStatus::Published, 'published_at' => now()])->save();

        return $p;
    }

    public function test_dead_links_and_duplicate_titles_are_fixed_idempotently(): void
    {
        $about = $this->page('/about/', 'History of HRI', '<a target="_blank" href="/library.html">Library</a> <a href="/cluster/">HPC</a> <a href="/responsive/">HRI</a>');
        $members = $this->page('/for-hri-members/', 'For HRI members', "<ul>\n\t<li><a href=\"/webmail/\">Webmail</a></li>\n\t<li><a href=\"/webadmin/\" rel=\"noopener\">Admin Login</a> (only intranet)</li>\n</ul>");
        $edited = $this->page('/academics/physics/inspire-ramanujan-fellowships/', 'Edited by an editor', 'x');

        $this->artisan('hri:fix-legacy-content')->assertSuccessful();
        $about->refresh();
        $html = $about->sections[0]['data']['html'];
        $this->assertSame('About HRI', $about->title);
        $this->assertStringContainsString('href="/about/facilities/library/"', $html);
        $this->assertStringContainsString('href="/about/facilities/cluster/"', $html);
        $this->assertStringContainsString('href="/"', $html);
        $this->assertStringNotContainsString('/library.html', $html);
        $members = $members->fresh()->sections[0]['data']['html'];
        $this->assertStringNotContainsString('webadmin', $members);
        $this->assertStringContainsString('/webmail/', $members);
        $this->assertSame('Edited by an editor', $edited->fresh()->title, 'editor titles are never overwritten');
        $this->assertSame(ContentStatus::Published, $about->status);
        $this->assertSame('/about/facilities/library/', Redirect::where('from_path', '/library.html')->value('to_url'));

        $this->artisan('hri:fix-legacy-content')->expectsOutputToContain('Changed 0 page(s).')->assertSuccessful();
    }
}
