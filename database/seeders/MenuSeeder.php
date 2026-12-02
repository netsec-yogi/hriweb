<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

/** Navigation transcribed from the legacy includes (nav-responsive, topnav, foot-nav). Every link preserved. */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $people = fn (string $d) => [
            ['Faculty', "/people/$d/fac/"], ['Adjunct Faculty', "/people/$d/adjunct-fac/"], ['Visiting Faculty/Scientist', "/people/$d/visit-fac/"],
            ['Postdoctoral Fellows', "/people/$d/pdf/"], ['Graduate Students', "/people/$d/grad-stu/"], ['M.Sc. Students', "/people/$d/msc-stu/"],
            ['Alumni/Past Faculty', '/academics/'.strtolower($d).'/alumni/'],
        ];
        $academics = fn (string $d, string $vsp) => [
            ['Research', "/academics/$d/research/"], ['Activities', "/academics/$d/activities/"], ['Publications', "/academics/$d/publications/"],
            ['Seminars & Colloquia', "/academics/$d/seminars-colloquia/"], ['Graduate Studies', "/academics/$d/grad-studies/"],
            ['Inspire/Ramanujan Fellowships', "/academics/$d/inspire-ramanujan-fellowships/"], ['Postdoctoral Fellowships', "/academics/$d/pdf-fellowships/"],
            ['Visiting Students', "/academics/$d/$vsp/"], ['People', '/people/'.ucfirst($d).'/', $people(ucfirst($d))],
        ];

        $this->menu('primary', 'Primary navigation', [
            ['About', '/about/', [
                ['History', '/about/history/'], ['Harish-Chandra', '/about/harish-chandra/'], ['Governing Council', '/about/council/'],
                ['Facilities', '/about/facilities/', [['Computer Centre', '/about/facilities/cc/'], ['Library', '/about/facilities/library/'],
                    ['Cluster Computing', '/about/facilities/cluster/'], ['RECAPP', 'https://www.hri.res.in/recapp/']]],
                ['Campus Facilities', '/campus-facility/'], ['How to Reach', '/how-to-reach/'],
            ]],
            ['People', '#', [
                ['Director', '/director.html'], ['Registrar', '/registrar.html'], ['Dean', '/dean-all.html'], ['CVO', '/cvo.html'],
                ['Mathematics', '/people/Mathematics/', $people('Mathematics')], ['Physics', '/people/Physics/', $people('Physics')],
                ['Admin & Technical', '/people/Administration/'],
            ]],
            ['Mathematics', '/academics/mathematics/research/', $academics('mathematics', 'math-vsp')],
            ['Physics', '/academics/physics/research/', $academics('physics', 'phy-vsp')],
            ['Events', '/events/', [['Seminars', '/seminars/'], ['Colloquia', '/colloquia/'], ['Conferences & Workshops', '/events/'], ['Foundation Day', '/foundation-day/'], ['News', '/news/']]],
            ['Advertisements', '/advertisements/'],
            ['Bye-Laws', 'https://www.hri.res.in/~rtihri/Bye-Laws.pdf'],
            ['Contact Us', '/contact/'],
        ]);

        $this->menu('quick', 'Quick links (top bar)', [
            ['e-Tenders', 'https://www.hri.res.in/~tenders/etenders/e-tenders.html'], ['Tenders', '/tenders/'], ['RTI', 'https://www.hri.res.in/~rtihri/'],
            ['RTI Disclosures', 'https://www.hri.res.in/~rtihri/HRI-RTI-Disclosures.pdf'], ['Vigilance', 'https://www.hri.res.in/~vigilanceinfo/vigilance-info.html'],
            ['Library', '/about/facilities/library/'], ['Computing', '/about/facilities/cc/'], ['Cluster Computing', '/about/facilities/cluster/'],
            ['RECAPP', 'https://www.hri.res.in/recap/'], ['Center for String Interactions', 'https://www.hri.res.in/~strings/'],
            ['Telephone Directory', '/tele-directory/'], ['Webmail', '/webmail/'],
            ['Major Achievements', 'https://www.hri.res.in/~advertiseinfo/major-achievements/achievements.html'],
        ]);

        $this->menu('footer', 'Footer', [
            ['For Visitors', '/for-visitors/'], ['For HRI Members', '/for-hri-members/'], ['Circulars & Notices', '/circulars-notices/'], ['Other Items', '/other-items/'],
            ['RTI', '/rtihri/'], ['Feedback & Helpdesk', '/hrifeedback-helpdesk/'], ['Help', '/help/'], ['Accessibility Statement', '/accessibility-statement/'], ['Hyperlinking Policy', '/hyperlinking-policy/'], ['Sitemap', '/sitemap/'], ['Website Policies', '/web-info/'],
            ['Privacy Policy', '/privacy-policy/'], ['Disclaimer', '/disclaimer/'], ['Terms & Conditions', '/terms-conditions/'], ['Copyright Policy', '/website-copyright/'],
            ['National Portal of India', 'https://india.gov.in/'],
            ['Facebook', 'https://www.facebook.com/profile.php?id=100085114831095'], ['X (Twitter)', 'https://twitter.com/AllahabadHri'],
            ['LinkedIn', 'https://www.linkedin.com/in/hri-allahabad-prayagraj-253754249/'], ['YouTube', 'https://www.youtube.com/channel/UCbL5k4FnxnUTWg8amIl3cAw/playlists'],
        ]);
    }

    private function menu(string $key, string $label, array $items): void
    {
        $menu = Menu::updateOrCreate(['key' => $key], ['label' => $label]);
        if ($menu->items()->exists()) {
            return; // never overwrite menus that administrators have edited
        }
        $save = function (array $items, ?int $parent) use (&$save, $menu) {
            foreach ($items as $pos => $i) {
                $row = $menu->items()->create(['parent_id' => $parent, 'label' => $i[0], 'url' => $i[1], 'position' => $pos, 'new_tab' => str_starts_with($i[1], 'http')]);
                $save($i[2] ?? [], $row->id);
            }
        };
        $save($items, null);
    }
}
