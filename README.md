# HRI website — modernised platform

Laravel 12 · PHP 8.4 · Vue 3 + TypeScript · Inertia (with SSR) · Tailwind CSS 4 · MySQL/MariaDB · Redis

Replaces the legacy hand-written PHP site (`../OLD_code`). It keeps every public URL, adds a secure CMS with
mandatory 2FA, IP-bound administration and an editorial workflow, and introduces a research-focused design system.

## Documentation
| | |
|---|---|
| [01 Assessment of the existing site](docs/01-assessment.md) | [06 Backup, rollback & DR](docs/06-backup-dr.md) |
| [02 URL preservation](docs/02-url-preservation.md) + [url-inventory.csv](docs/url-inventory.csv) | [07 Compliance readiness (GIGW, WCAG, CERT-In, OWASP, ISO)](docs/07-compliance-readiness.md) |
| [03 Phased plan](docs/03-modernisation-plan.md) | [08 Administrator manual](docs/08-administrator-manual.md) |
| [04 Security architecture & hardening](docs/04-security-hardening.md) | [09 Editor manual](docs/09-editor-manual.md) |
| [05 Deployment & operations](docs/05-deployment.md) | Server config: [deploy/](deploy/) |

## Local development
Needs Docker and Node 22. `tools/php` runs commands in a PHP 8.4 container (`../hri-web-docker/Dockerfile`).
```bash
docker build -t hri-php84:dev ../hri-web-docker
cp .env.local.example .env && tools/php php artisan key:generate && touch database/database.sqlite
tools/php composer install && npm ci
tools/php php artisan migrate --seed
HRI_DOCKER_OPTS="-v $PWD/../OLD_code:/legacy:ro" tools/php php artisan hri:import-legacy-pages /legacy
npm run build
HRI_DOCKER_OPTS="-p 127.0.0.1:8080:8080" tools/php php artisan serve --host=0.0.0.0 --port=8080
tools/php php artisan hri:create-admin you@hri.res.in "Your Name"   # then open /admin-portal/login
tools/php php artisan test
```

## Code map
| Path | What |
|---|---|
| `app/Cms/ResourceRegistry.php` | Declarative definition of every admin content type (fields, validation, permissions) |
| `app/Cms/SectionRegistry.php` | Page-builder block types and their validation/sanitisation |
| `app/Services/WorkflowService.php`, `app/Enums/ContentStatus.php` | Draft → Submitted → Under review → Approved → Published |
| `app/Http/Middleware/*` | IP binding, 2FA gate, re-authentication, idle timeout, security headers |
| `app/Http/Controllers/Site/*` | Public site, one controller per legacy URL family |
| `app/Console/Commands/*` | Legacy DB/page/asset importers, admin bootstrap, security digest |
| `database/legacy/queries.php` | Legacy → new mapping SQL (check with `hri:import-legacy-db --check`) |
| `resources/js/Pages/Site`, `resources/js/Pages/Admin` | Vue pages; `Components/Site/FareyMotif.vue` is the visual signature |
