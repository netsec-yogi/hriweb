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
            // Hindi home page (the language switch in the header points here). Introduction text is the institute's own Hindi text from the legacy /hi/ page.
            '/hi/' => ['हरीश-चन्द्र अनुसंधान संस्थान', '<p>हरीश-चन्द्र अनुसंधान संस्थान (एच.आर.आई.) गणित और सैद्धांतिक भौतिकी के शोध में समर्पित एक प्रमुख संस्थान है। यह प्रयागराज (इलाहाबाद), भारत में अवस्थित परमाणु ऊर्जा विभाग, भारत सरकार द्वारा वित्त-पोषित संस्था है।</p>'
                .'<p>यहाँ बीजगणित, विश्लेषण, ज्यामिति और संख्या सिद्धांत गणित में शोध के प्राथमिक क्षेत्र हैं जबकि खगोलभौतिकी, संघनित पदार्थ भौतिकी, कण भौतिकी, क्वाण्टम सूचना एवं अभिकलन, और रज्जु (String) सिद्धांत भौतिकी के प्राथमिक शोध क्षेत्र हैं।</p>'
                .'<p>संस्थान गणित और सैद्धांतिक भौतिकी दोनों में पीएचडी कार्यक्रम चलाता है, और भौतिकी में एमएससी कार्यक्रम भी चलाता है। संस्थान स्नातक और परास्नातक छात्रों के लिए विजिटिंग छात्र कार्यक्रम और विभिन्न आउटरीच कार्यक्रम चलाता है।</p>'
                .'<h2>हिन्दी में उपलब्ध पृष्ठ</h2><ul>'
                .'<li><a href="/contact/hi/">संस्थान से संपर्क</a></li><li><a href="/rtihri/hi/">सूचना का अधिकार अधिनियम - 2005</a></li>'
                .'<li><a href="/circulars-notices/hi/">परिपत्र / नोटिस / रिपोर्ट</a></li><li><a href="/campus-facility/hi/">कैंपस में सुविधाएँ</a></li>'
                .'<li><a href="/for-visitors/hi/">आगंतुकों हेतु</a></li><li><a href="/about/facilities/mathgradp/hi/">गणित में प्रवेश</a></li>'
                .'<li><a href="/about/facilities/physjest/hi/">भौतिकी में प्रवेश</a></li><li><a href="/about/facilities/cc/hi/">कंप्यूटिंग सुविधाएं</a></li>'
                .'<li><a href="/web-info/hi/">वेबसाइट रखरखाव की जानकारी</a></li><li><a href="/website-copyright/hi/">कॉपीराइट नीति</a></li>'
                .'<li><a href="/hrifeedback-helpdesk/hi/">प्रतिक्रिया / सहायता</a></li></ul>'
                .'<p lang="en"><a href="/">English home page</a></p>'],
        ];
        foreach ($pages as $path => [$title, $html]) {
            $page = Page::withTrashed()->where('path', $path)->first();
            if ($page && $page->status !== ContentStatus::Draft) {
                continue;
            }
            $page ??= new Page(['path' => $path, 'title' => $title, 'layout' => 'standard', 'summary' => $path === '/hi/' ? 'हरीश-चन्द्र अनुसंधान संस्थान, प्रयागराज: गणित और सैद्धांतिक भौतिकी में मौलिक अनुसंधान।' : $title.' of the Harish-Chandra Research Institute website.',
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
    
        // Repair dead links and duplicate titles in imported legacy pages (no-op until the import has run).
        \Illuminate\Support\Facades\Artisan::call('hri:fix-legacy-content');
    }
}
