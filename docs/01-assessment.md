# 1. Assessment of the existing HRI website

*Basis: the code copy in `OLD_code/` (3,517 files). The production database, server configuration and the
shared include directory `/usr/src/_includes/` (DB connection, helper functions, talk queries) were **not**
part of the copy. Findings that depend on them are marked "to verify on the server". PDF contents were not opened.*

## 1.1 Architecture

| Aspect | Finding |
|---|---|
| Runtime | Hand-written procedural PHP on Apache/OpenBSD (default Apache "It worked" `index.html` still in web root). PHP version not determinable from code. `webadmin/events/get_meeting.inc.php` uses `mysql_query()`, removed in PHP 7: that page is either dead or the server runs PHP 5.x (verify). |
| Structure | One directory per URL; `index.php` includes a header, one `*.html.php` content fragment and a footer. Hindi mirrors live in `…/hi/` sub-directories. |
| Data | MySQL via PDO for people, positions, designations, disciplines, affiliations, publications and authors, talks (speakers, categories), meetings, news, tenders and users/roles. Column names were reconstructed from the `webadmin` INSERT/UPDATE statements (`database/legacy/queries.php`). |
| Admin | `webadmin/`: session-based CMS with CKEditor 4-era editor, user roles (`userrole`), no 2FA, no IP restriction visible in code, `magicquotes.inc.php` shim. |
| Front-end | jQuery 1.4.4 / 1.10.0, jQuery UI 1.10.4, responsive-nav, ResponsiveSlides. Several jQuery copies loaded on the same page. |
| Change control | None. 262 backup copies (`*.php-bak`, `*-just-prev-…`, `*.save`) sit in the web root, as do historical layouts. |

## 1.2 Security findings (priority order)

| # | Severity | Finding | Remediation in the new platform |
|---|---|---|---|
| S1 | Critical | **phpMyAdmin (850 files) inside the public web root.** | Not deployed. Nginx returns 404 for `/phpMyAdmin`. DB administration only over SSH tunnel. |
| S2 | Critical | **262 backup files with non-`.php` extensions** (e.g. `index.php-just-previous`, `*.php-bak`) are served as **plain text, exposing source code**, include paths and potentially credentials. | Not carried over; Nginx denies these patterns; only `public/index.php` can execute. |
| S3 | High | Test/diagnostic artefacts are public: `sanjai-hello-test/`, `webadmin/compat_lib_check.php`, `bgplg/` (BGP looking glass), Apache test page. | Removed (inventory action `remove-from-docroot`). |
| S4 | High | Admin portal: password-only, publicly reachable, no rate limiting, no lockout visible, `password_compatibility_library.php` suggests PHP < 5.5 era hashing. | Mandatory TOTP 2FA, IP binding, Argon2id, throttling, progressive lockout, audit trail. |
| S5 | High | `magicquotes.inc.php` / 150 files depend on legacy input "cleaning" instead of output escaping; 170 files read `$_GET/$_POST` directly. | Laravel Form Requests/validation; Vue templates escape by default; rich text allow-list sanitised. |
| S6 | Medium | Outdated JS libraries with known XSS CVEs (jQuery < 3.5, jQuery UI 1.10). | No jQuery. Vue 3, dependencies audited in CI (`npm audit`, `composer audit`). |
| S7 | Medium | No CSP, HSTS or framing protection except `X-Frame-Options` on the homepage. | Full header set and nonce-based CSP on every response. |
| S8 | Medium | Residential phone numbers (`phone_res1/2`) stored and exposed through the telephone directory code paths. | Not migrated (data minimisation, DPDP Act 2023). Only office numbers are shown. |
| S9 | Low | E-mail addresses printed in clear text. | Obfuscated on profiles. |

## 1.3 Accessibility and quality (GIGW 3.0 / WCAG 2.2)

* Layout tables, `<font>`, `<center>`, `<marquee>` (WCAG 2.2.2 failure), missing `alt` text on many images.
* Mega-menu works on hover only; not operable by keyboard (WCAG 2.1.1).
* No skip link, inconsistent heading hierarchy (hidden `<h1>` on homepage), low-contrast text in places.
* "Last updated" is printed as **today's date** on every page (`date('d-m-Y')`), which is misleading. The new site shows the real modification date.
* Hindi pages exist for most sections, but many are stale copies of the English ones.

## 1.4 Content inventory (summary)

See `url-inventory.csv` for every file and URL and the action taken.

| Category | Count | Treatment |
|---|---|---|
| Page URLs imported into the CMS at the same path | 61 (+8 root `*.html` pages) | `hri:import-legacy-pages`, now 70 CMS pages (47 English, 23 Hindi) |
| Page URLs served by database-driven routes | 74 | People, publications, talks, meetings, news, tenders, directory, sitemap |
| Pages needing a decision | 15 | Mostly covered by routes; see 02-url-preservation.md |
| Static files kept at the same URL (PDF, images) | 1,049 | `hri:sync-legacy-assets` |
| Backup / test / tool files removed from public access | 1,814 | Not deployed |
| Internal include fragments | 368 | Content imported; not routable |

## 1.5 External dependencies to keep working

* `/~user/` home directories (`~physics`, `~physjest`, `~rtihri`, `~tenders`, `~strings`, `~libweb`, `~advertiseinfo`, `~omnotices`, `~vigilanceinfo`): linked from the navigation and homepage. They are proxied unchanged (see deploy/nginx). Migrating them is a separate phase.
* `recapp/`, `recap/`, `cmschool/`, `pai/`, `triveni/`: separate sub-sites; recap/ imported, the others to be reviewed with their owners.
* `webmail/`: an information page only; preserved.
