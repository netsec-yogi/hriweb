# 2. URL and functionality preservation

**Rule:** every URL that worked on the old site either works unchanged, returns a 301 to its new home,
or (for removed test/backup files) returns 404/410 by deliberate decision.

| Legacy URL pattern | New handler | Notes |
|---|---|---|
| `/` | `HomeController` | Homepage blocks editable as CMS page `/` |
| `/about/…/`, `/contact/`, `/for-visitors/`, `/rtihri/` … (61 + `/hi/` mirrors) | CMS page with identical `path` | Imported by `hri:import-legacy-pages` |
| `/director.html`, `/registrar.html`, `/dean-all.html`, `/cvo.html` (+ `-hi`) | CMS pages at the same path, `.html` kept | Linked from menus and external sites |
| `/people/{Mathematics,Physics,Administration}/` | `PeopleController@discipline` | Case-sensitive, as before |
| `/people/{D}/{fac,adjunct-fac,visit-fac,pdf,grad-stu,msc-stu}/` | `PeopleController@show` | Same group slugs |
| `/people/{D}/{emailname}/` | Profile | Slug = e-mail local part, exactly as the old `.htaccess` rule |
| `/academics/{d}/publications/` | `PublicationController` | Filters by year/type/keyword |
| `/academics/{d}/alumni/` | `PeopleController@alumni` | Past positions |
| `/academics/{d}/seminars-colloquia/`, `…/activities/all/seminars_colloquia/` | `TalkController` | |
| `/academics/{d}/activities/`, `…/activities/all/meetings/` | `MeetingController` | |
| `/seminars/`, `/talks/`, `/colloquia/`, `/colloquia/{d}/`, `/foundation-day/`, `/triveni/`, `/mehta/`, `/harish-chandra/` | `TalkController` (series) | |
| `/events/`, `/news/`, `/news/hi/`, `/archives/`, `/awards/`, `/tenders/`, `/tele-directory/` | Dedicated controllers | `/news_hi/` → 301 → `/news/hi/` |
| `/sitemap/` | HTML sitemap; `/sitemap.xml` added | |
| `*.pdf`, images, etc. (1,049 files) | Same URL, served by Nginx from `legacy-public/` | Fallback: `LegacyAssetController` (path-traversal safe) |
| `/~user/…` | Proxied to the legacy userdir host | Unchanged |
| Anything else | Admin-managed **Redirects** (301/302/410) → CMS page → legacy file → 404 | Redirect hits are counted |

### Pages needing an owner's decision
`/academics/*/resources/`, `/academics/*/visitors/`, `/forms/`, `/activities/`, `/terms-conditions/`,
`/webmail/hi/`, `/opportunities/hi/`, `/advertisements/hi/`, `/about/hi/`: their fragments contain PHP logic
or are missing. Recreate them in Admin → Pages (same path), or add a redirect. `/tele-directory-just-prev/`
now redirects to `/tele-directory/`, and the old admin and tool paths return 410 (seeded by `GigwPagesSeeder`).

### Verification before go-live
```bash
# 1. Every page URL in the inventory must return 200/301 on staging:
awk -F, '$2=="page"{print $1}' docs/url-inventory.csv | while read u; do
  printf "%s %s\n" "$(curl -s -o /dev/null -w '%{http_code}' "https://staging.hri.res.in$u")" "$u"; done | sort | uniq -c -w3
# 2. Crawl the old site's outbound links from Google Search Console "Top linked pages" and replay them.
```
