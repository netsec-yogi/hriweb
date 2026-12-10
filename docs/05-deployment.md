# 5. Deployment and operations

## 5.1 Environments
| Env | Host | Purpose | Data |
|---|---|---|---|
| Development | developer laptop / container (`tools/php`) | Coding | SQLite, seeded |
| Staging | `staging.hri.res.in` (IP-restricted, `noindex`) | UAT, migration rehearsals, VAPT target | Nightly sanitised copy of production |
| Production | `www.hri.res.in` | Live | — |

## 5.2 Server prerequisites (Ubuntu 24.04 LTS or RHEL 9)
PHP **8.4** FPM with `intl mbstring gd zip bcmath pdo_mysql redis opcache`; Nginx ≥ 1.25; MariaDB 10.11 / MySQL 8.0;
Redis 7; Node 22 (build and SSR only); ClamAV; Composer 2; `age`, `zstd`, `rclone` for backups.

## 5.3 First installation
```bash
sudo useradd -r -m -d /srv/hri hri
sudo -u hri mkdir -p /srv/hri/{releases,shared/storage/{app/public,app/private,framework/{cache,sessions,views},logs},legacy-public,tmp,bin}
sudo -u hri cp .env.example /srv/hri/shared/.env && sudo -u hri chmod 600 /srv/hri/shared/.env   # fill in secrets
sudo cp deploy/nginx/hri.conf /etc/nginx/sites-available/ && sudo ln -s ../sites-available/hri.conf /etc/nginx/sites-enabled/
sudo cp deploy/php/99-hri.ini /etc/php/8.4/fpm/conf.d/ && sudo cp deploy/php/hri-fpm-pool.conf /etc/php/8.4/fpm/pool.d/hri.conf
sudo cp deploy/systemd/* /etc/systemd/system/ && sudo systemctl daemon-reload
sudo cp deploy/scripts/*.sh /srv/hri/bin/
sudo -u hri /srv/hri/bin/deploy.sh main             # first release
sudo -u hri php /srv/hri/current/artisan key:generate --force   # once; then back up APP_KEY offline
sudo systemctl enable --now hri-queue hri-ssr hri-scheduler.timer
sudo -u hri php /srv/hri/current/artisan hri:create-admin it-officer@hri.res.in "IT Officer"
```

## 5.4 Content migration runbook (staging first, then production at cut-over)
```bash
cd /srv/hri/current
php artisan hri:import-legacy-db --check          # compare legacy schema with database/legacy/queries.php
php artisan hri:import-legacy-db --dry-run        # full run inside a transaction, rolled back, prints counts
php artisan hri:import-legacy-db                  # idempotent: safe to repeat during the parallel run
php artisan hri:import-legacy-pages            # uses the copy bundled in database/legacy/source; never overwrites edited pages
php artisan hri:sync-legacy-assets /path/to/legacy/docroot --dest=/srv/hri/legacy-public
```
**Images → Media Library** (after the content imports above; idempotent, leaves original files in place):
```bash
php artisan hri:media-migrate --source=/path/to/legacy/docroot --dry-run
php artisan hri:media-migrate --source=/path/to/legacy/docroot
php artisan hri:media-migrate --verify     # must report 0 problems before any legacy image file is removed
```
It imports profile photographs (originals from the legacy site), the homepage slideshow, `/photos/`
(campus) and other legacy image folders, re-links images embedded in pages/news/talks to library records,
and records each file's old URL: if a legacy image file is later retired, its old address redirects to the
managed copy. Images on third-party sites are listed for manual replacement, never hot-linked silently.

Storage: public variants on the `public` disk (`storage/app/public/media`, served by nginx with immutable
caching), private masters on the `local` disk. For S3-compatible object storage or a CDN set
`HRI_MEDIA_DISK=s3` (and the `AWS_*` settings incl. `AWS_URL` for the CDN host); the private disk should
stay on local or a separate private bucket. Back up `storage/app/private/media-masters` with the rest of
`storage/app` (deploy/scripts/backup.sh already does).

**Fallback when no legacy database dump is available** — import from the public website instead.
The crawler is read-only, polite (one request at a time, delay between requests), never downloads PDFs and
never collects residential telephone numbers:
```bash
python3 -I tools/scrape_live_site.py storage/app/legacy-scrape --base http://www.hri.res.in --delay 0.5
php artisan hri:import-legacy-json storage/app/legacy-scrape --dry-run
php artisan hri:import-legacy-json storage/app/legacy-scrape   # idempotent; people, profiles, top-5 publications,
                                                                # photos, alumni, admin staff, news, awards, events
```
This does not cover talk/seminar history, full publication lists or Hindi names, which exist only in the
legacy database; run `hri:import-legacy-db` as well as soon as a dump is available (records are matched by slug).

Reconcile: row counts per table (legacy vs new), 50 random profiles compared side by side, every
`serve-as-static-asset` URL returns 200, the URL replay in 02 §Verification reaches ≥ 99.5 %.

## 5.5 Routine release
`/srv/hri/bin/deploy.sh <tag>`: clone into a new release directory, `composer install --no-dev`, `composer audit`,
`npm ci && npm run build`, cache config/routes/views, **back up and ask for explicit `APPLY` before running migrations**,
switch the `current` symlink atomically, reload FPM, restart queue and SSR, health check `/up`, keep 5 releases.

Rollback: `deploy.sh --rollback` (code only). If a migration was applied, restore the pre-migration backup (06 §3).

## 5.6 CI/CD
`.github/workflows/ci.yml` (adaptable to GitLab CI): composer and npm audits, Pint, `vue-tsc`, production build,
PHPUnit (28 tests: IP binding, proxy spoofing, 2FA enrolment, replay, recovery codes, lockout, re-authentication,
idle timeout, RBAC, editorial workflow, separation of duties, scheduling, rollback, XSS sanitisation, legacy URLs,
redirects, path traversal, headers, SEO, error disclosure, legacy import), and secret scanning. Production deploys
are manual and tag-based, with two-person approval in the Git host.

## 5.7 Monitoring
* Uptime: external probe of `/up` and `/` every minute (e.g. NIC monitoring or UptimeRobot); alert by SMS/e-mail.
* Errors: `storage/logs/laravel.log` and `security.log` → central syslog; optionally Sentry (self-hosted) with PII scrubbing.
* Performance: FPM status (`/fpm-status`, localhost only), Nginx `$request_time`, Redis `INFO`, slow query log > 1 s.
* Security: daily digest e-mail; weekly review of Admin → Security centre; quarterly access review of users and roles.

## 5.8 Maintenance window
`php artisan down --secret=<token> --render=errors::503`, then work, then `php artisan up`. Announce 48 h ahead on the homepage callout.

## After every deployment: legacy URL check

```bash
php artisan optimize:clear && php artisan optimize
php artisan db:seed --class=LegacyPagesSeeder --force   # restores any missing legacy page (/registrar.html, /contact/ …); skips existing ones
php artisan hri:legacy-url-audit -v                     # exits non-zero if any legacy URL, menu link or in-page link returns 4xx/5xx
```

Paths served by the old server (`/~tenders/…`, `/~vigilanceinfo/…`, `/recapp/` …) are 301-redirected to
`HRI_LEGACY_ORIGIN` (default `https://www.hri.res.in`) with path and query kept; prefixes are set by
`HRI_LEGACY_ORIGIN_PREFIXES` (default `/~,/recapp/`). **When hri.res.in is moved to this application, set
`HRI_LEGACY_ORIGIN` to the old server's new host name first**, or those links will stop working. If it ever names
this site's own host, the redirect is skipped and the path returns 404 rather than looping.
