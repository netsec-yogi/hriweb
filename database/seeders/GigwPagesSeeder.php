<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Page;
use App\Models\Redirect;
use Illuminate\Database\Seeder;

/**
 * GIGW 3.0 mandatory pages that the legacy site lacked (published; content approved for go-live),
 * plus redirects for legacy URLs decided in docs/02. Pages edited later in the admin are never overwritten:
 * only a page still in Draft is published here.
 */
class GigwPagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            '/help/' => ['Help', '<h2>Using this website</h2><p>Use the main menu, the search box or the <a href="/sitemap/">sitemap</a>. Text can be enlarged with your browser (Ctrl + / Cmd +). Documents in PDF format need a PDF reader.</p><h2>Contact</h2><p>For problems with the website, write to the Web Information Manager (see <a href="/web-info/">website information</a>).</p>'],
            '/hyperlinking-policy/' => ['Hyperlinking Policy', '<h2>Links to this website</h2><p>Prior permission is not required to link to content on this website. Pages must not be loaded into frames on other sites.</p><h2>Links to other websites</h2><p>Links to external websites are provided for convenience. HRI is not responsible for their content or availability, and a link is not an endorsement.</p>'],
            '/accessibility-statement/' => ['Accessibility Statement', '<p>HRI is committed to making this website usable by everyone, including people with disabilities, in line with the Guidelines for Indian Government Websites (GIGW 3.0) and WCAG 2.2 Level AA.</p><h2>Features</h2><ul><li>Keyboard-operable navigation and a "skip to main content" link</li><li>Text alternatives for images</li><li>Sufficient colour contrast and resizable text</li><li>Content in English and Hindi</li></ul><h2>Known limitations</h2><p>Some older PDF documents are scanned images and may not be readable by screen readers. On request we will provide them in an accessible format.</p><h2>Feedback</h2><p>Please report accessibility problems via the <a href="/hrifeedback-helpdesk/">feedback page</a>.</p>'],
        ];
        foreach ($pages as $path => [$title, $html]) {
            $page = Page::withTrashed()->where('path', $path)->first();
            if ($page && $page->status !== ContentStatus::Draft) {
                continue;
            }
            $page ??= new Page(['path' => $path, 'title' => $title, 'layout' => 'standard', 'summary' => $title.' of the Harish-Chandra Research Institute website.',
                'sections' => [['id' => 'body', 'type' => 'rich_text', 'visible' => true, 'data' => ['heading' => null, 'html' => $html]]]]);
            $page->status = ContentStatus::Published;
            $page->published_at = now();
            $page->save();
        }

        foreach ([
            ['/tele-directory-just-prev/', '/tele-directory/', 301],
            ['/tele-directory-just-prev/hi/', '/tele-directory/', 301],
            ['/website-copyright-old/', '/website-copyright/', 301],
            ['/sanjai-hello-test/', '/', 410],
            ['/webadmin/', '/', 410],
            ['/web-admin/', '/', 410],
            ['/phpMyAdmin/', '/', 410],
            ['/index.html', '/', 301],
            ['/index.php', '/', 301],
        ] as [$from, $to, $code]) {
            Redirect::firstOrCreate(['from_path' => $from], ['to_url' => $to, 'status_code' => $code]);
        }
    }
}
