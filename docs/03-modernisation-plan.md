# 3. Phased modernisation plan

The old site stays live and unchanged until phase 6. All work happens on a staging host (`staging.hri.res.in`,
`noindex`, IP-restricted) with a **read-only replica** of the legacy database.

| Phase | Scope | Exit criteria | Status in this repository |
|---|---|---|---|
| 0. Assessment | Code audit, URL inventory, risk register | 01 and 02 signed off by the Web Committee | Done (docs/01, 02, url-inventory.csv) |
| 1. Immediate hardening of the **old** site (1 week, independent of the rebuild) | Remove phpMyAdmin, backup files and test dirs from the docroot; restrict `/webadmin` by IP in Apache; enable HTTPS-only + HSTS | VAPT re-test of S1–S3 is clean | Actions listed in 01 §1.2 |
| 2. Platform | Laravel 12 / PHP 8.4, schema, security core (2FA, IP binding, RBAC, audit) | Test suite green in CI | Done |
| 3. Public site | Design system, all public templates, SSR, SEO, accessibility | Lighthouse ≥ 90 (performance, accessibility, SEO) on 10 representative URLs; manual NVDA/VoiceOver pass | Done. Local measurement with SSR + gzip (Lighthouse 12, mobile, simulated slow 4G): Performance 93–97, Accessibility 100, Best practices 100, SEO 100 on `/`, `/about/history/`, `/people/Physics/fac/`, `/seminars/`. Re-measure on staging hardware |
| 4. Admin portal | CMS, page builder, workflow, documents, menus, security & compliance centre | Editors trained; UAT sign-off | Done |
| 5. Content migration | `hri:import-legacy-db --check`, then a dry run, then the import; pages and assets; owners review the "needs decision" list | Integrity report reconciled (row counts, spot checks of 50 profiles, all PDFs reachable) | Importer tested on a schema fixture; **must be run against the real DB** |
| 6. Cut-over | Content freeze (48 h) → final import → DNS/TLS switch → monitoring | URL replay ≥ 99.5 % 200/301; no P1 defects for 7 days | Runbook in 05-deployment.md |
| 7. Assurance | CERT-In empanelled VAPT, STQC/GIGW audit, accessibility audit | Certificates obtained, then (and only then) the badges may be displayed | Compliance records module ready |

## Decisions and assumptions
* **MySQL/MariaDB** retained (legacy is MySQL; avoids a cross-engine migration). PostgreSQL works without code changes.
* **Inertia + Vue 3 + TypeScript with SSR**: one codebase for public site and admin, server-rendered HTML for SEO, and a full SPA experience in the admin.
* The admin lives under a configurable prefix (`/admin-portal` by default), **not** `/webadmin`. The old path returns 404.
* Hindi content: the importer brings over the existing `/hi/` pages; translation completeness is an editorial task tracked per page.
