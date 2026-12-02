# 4. Security architecture and hardening

## 4.1 Admin portal controls (all enforced server-side)

| Control | Implementation | Code |
|---|---|---|
| IP binding | Every admin route, **including the login form**, passes `RestrictAdminNetwork`. Before sign-in: the IP must be in an institution range (`HRI_ADMIN_NETWORKS` or the DB) or in some user's personal range. After the password step: the user's **personal** ranges apply if they have any, otherwise the institution ranges. Refusals return **404** (the portal is not revealed) and are logged, at most one event per IP per minute. | `app/Http/Middleware/RestrictAdminNetwork.php`, `app/Services/AdminNetworkPolicy.php` |
| Proxy trust | `X-Forwarded-For` is honoured **only** from IPs in `HRI_TRUSTED_PROXIES`. A spoofed header from any other peer is ignored (tested). Never set this to `*`. | `bootstrap/app.php` |
| CIDR safety | Ranges wider than /8 (IPv4) or /16 (IPv6), and `0.0.0.0/0`, are refused. | `app/Support/IpMatcher.php` |
| Emergency access | Institution-wide grant flagged *emergency*, mandatory expiry ≤ 72 h, mandatory justification, e-mail alert to security admins, hourly reminder while active, auto-purge 30 days after expiry. | `SecurityController@storeNetwork`, `hri:security-digest` |
| Mandatory 2FA | TOTP (RFC 6238, ±30 s). No session is authenticated until TOTP succeeds; accounts without 2FA are forced into enrolment. No bypass flag exists. | `AuthController`, `TwoFactorController`, `EnsureTwoFactorAuthenticated` |
| TOTP replay | A code that has been accepted cannot be reused within its window. | `TwoFactorService::verify` |
| Recovery codes | 10 single-use codes, stored as Argon2id hashes inside an encrypted column, shown once, regenerable after re-authentication. | `TwoFactorService` |
| Re-authentication | Users, roles, trusted networks, session revocation, password change, recovery-code regeneration and deletions require a TOTP within the last 10 min. | `RequireRecentTwoFactor` |
| Passwords | Argon2id (64 MB, t=4), minimum 14 characters with mixed classes, checked against breached-password corpus (k-anonymity), 180-day expiry, all other sessions end on change. | `config/hashing.php`, `AccountController` |
| Brute force | Route throttles per IP and per account, plus progressive account lockout (15 → 30 → 60 … min, max 24 h) after 5 failures, including failed TOTP. Unknown accounts take the same hashing time. | `AuthController::registerFailure` |
| Sessions | Database driver (listable and revocable), encrypted payload, `HttpOnly`, `Secure`, `SameSite=Lax`, `__Host-` cookie prefix, regenerated at login, 20-minute idle timeout, expire on browser close, max 2 concurrent sessions. | `config/session.php`, `AdminIdleTimeout` |
| Authorisation | spatie/laravel-permission. Six least-privilege roles. Every controller action checks a permission. Authors cannot approve their own content. | `RolesAndPermissionsSeeder`, `ResourceRegistry::permission` |
| Audit | Append-only `audit_logs` (model refuses update and delete) plus `storage/logs/security.log`, kept 400 days. Secrets are redacted. | `AuditLogger`, `AuditLog` |
| Alerts | Login e-mail to the user (flagged when from a new IP); security-admin alerts on network changes, brute-force spikes and active emergency grants; daily digest. | `AdminLoginNotification`, `SecurityAlert`, `routes/console.php` |

## 4.2 Application security (OWASP Top 10 / ASVS L2 mapping)

| Risk | Mitigation |
|---|---|
| A01 Broken access control / IDOR | Permission check on every admin action; public queries always filter on `live()` / `is_public`; revisions are verified to belong to the record being restored. |
| A02 Cryptographic failures | TLS 1.2+ only, HSTS preload, encrypted 2FA secrets and sessions (`APP_KEY`), Argon2id. |
| A03 Injection / XSS | Eloquent and bound parameters only (no raw user SQL). Vue auto-escaping. All rich text passes the Symfony HtmlSanitizer allow-list (scripts, event handlers, `javascript:` URLs, iframes, forms and styles removed), on save **and** at import. URL fields accept only `http(s)`, `mailto` or site paths. |
| A04 Insecure design | Page builder stores **structured data**: no block can carry PHP or JS. Unknown block types are rejected. |
| A05 Misconfiguration | Hardened `php.ini` (`expose_php=Off`, `allow_url_fopen=Off`, dangerous functions disabled, `open_basedir`), only `index.php` executes, dotfiles and backups denied, no debug in production, generic error pages. |
| A06 Vulnerable components | `composer audit` and `npm audit` in CI and on every deploy; Dependabot/Renovate recommended; no jQuery. |
| A07 Identification & auth failures | §4.1 |
| A08 Integrity | Locked dependencies (`composer.lock`, `package-lock.json`), CI build, release directories, SHA-256 of every uploaded file. |
| A09 Logging & monitoring | Security log, audit log, login events, digest; ship `storage/logs/*.log` and Nginx logs to the central syslog/SIEM (rsyslog → NIC SOC / institute SIEM). |
| A10 SSRF | The application makes no server-side fetches of user-supplied URLs. `allow_url_fopen=Off`. |
| CSRF | Laravel CSRF token on all state-changing requests; SameSite cookies. |
| Clickjacking | `X-Frame-Options: DENY` and CSP `frame-ancestors 'none'`. |
| Uploads | Extension **and** sniffed MIME allow-list, 20 MB limit, random server-side filenames, stored outside the code tree, private files on a non-public disk, ClamAV scan via `clamd` (infected uploads refused and audited), legacy files served with a sandboxing CSP. |
| Path traversal | Legacy file fallback resolves `realpath()` and requires the result to stay inside the asset root (tested). |
| DoS | Nginx `limit_req` / `limit_conn`, Laravel throttles on login, search and upload, FPM `request_terminate_timeout`, caching of hot queries. |

## 4.3 HTTP headers sent on every response
`Content-Security-Policy` (per-request nonce, `default-src 'self'`, `object-src 'none'`, `frame-ancestors 'none'`),
`Strict-Transport-Security`, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`,
`Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy`. Admin responses add `Cache-Control: no-store` and `X-Robots-Tag: noindex`.

## 4.4 Server checklist
- [ ] Dedicated `hri` Unix user; code owned by a deploy user and read-only to PHP-FPM; only `storage/` writable.
- [ ] `deploy/php/99-hri.ini` and `deploy/php/hri-fpm-pool.conf` installed; `php -i | grep disable_functions` verified.
- [ ] Nginx config from `deploy/nginx/hri.conf`; `nginx -t`; SSL Labs grade A+.
- [ ] Database accounts: `hri_app` (DML only on `hri_web`), `hri_migrate` (DDL, used only by deploy), `hri_backup` (SELECT, LOCK TABLES), `hri_legacy_ro` (SELECT on legacy). MySQL bound to localhost or private VLAN, TLS for remote connections.
- [ ] Redis bound to 127.0.0.1 with `requirepass`; `rename-command FLUSHALL ""`.
- [ ] `.env` mode 0600, outside the release directory, backed up encrypted. `APP_DEBUG=false`, `APP_ENV=production`.
- [ ] Firewall: 80/443 public; SSH only from the IT VLAN with keys; fail2ban on SSH and Nginx 4xx bursts.
- [ ] Time sync with NTP servers of NIC/NPL (CERT-In direction: logs must use synchronised time).
- [ ] ClamAV `clamd` running, signatures updating (`freshclam`).
- [ ] Unattended security updates for the OS; monthly patch window recorded in Admin → Compliance → *Security patch*.

## 4.5 Things that are deliberately *not* done
* IP binding is **in addition to** 2FA, never instead of it.
* No "remember me" for administrators.
* No certification or compliance badge is displayed anywhere until HRI actually obtains it.
