# 8. Administrator manual (IT officer / security administrator)

## Signing in
1. Go to `https://www.hri.res.in/admin-portal/login` **from an approved network** (campus or an approved static IP). From anywhere else the address shows "Page not found"; this is intentional.
2. Enter your e-mail and password, then the 6-digit code from your authenticator app.
3. First sign-in: scan the QR code, enter the code, and **store the 10 recovery codes offline**.

Sessions end after 20 minutes of inactivity or when the browser closes. At most two sessions per person.

## Roles
| Role | Can |
|---|---|
| super-admin | Everything. Keep to two named officers. |
| security-admin | Security centre, users, audit log, compliance records. Cannot publish content. |
| content-manager | Create, edit, review and publish all content; menus, documents, redirects, people, publications. |
| reviewer | Review and approve or return content. |
| editor | Create and edit drafts, upload documents, submit for review. |
| academic-data-editor | Maintain people profiles and publication lists. |

## Adding an administrator
Users & roles → *Invite*. The person receives a set-password e-mail, then must enrol 2FA at first sign-in.
If the person signs in from home, add their **static** IP under Security centre → Trusted networks → *Applies to: <person>*.

## Lost phone
Users & roles → *Reset 2FA* (reason required; this ends all their sessions). They enrol again at the next sign-in.
They can also sign in once with a recovery code and then generate new codes under My account.

## Changing approved IP addresses
Security centre → Trusted networks. Every change requires a fresh TOTP code and a written justification, is
audit-logged and e-mailed to all security administrators. Server-wide ranges are in `HRI_ADMIN_NETWORKS` (`.env`),
and the campus range should also be set in the Nginx `location ^~ /admin-portal` block.

### Emergency access (e.g. campus network outage)
Two people: one super-admin requests, a second security-admin adds an *Emergency* range with an expiry of no more
than 72 h and a justification. Remove it as soon as it is no longer needed. While it is active, the hourly digest reminds everyone.

### Locked out completely (no approved network reachable)
From the server console (SSH from the IT VLAN): `php artisan tinker`, then
`App\Models\TrustedNetwork::create(['cidr'=>'x.x.x.x','label'=>'Emergency','is_emergency'=>true,'expires_at'=>now()->addHours(4),'justification'=>'…'])`.
Record it in Compliance as an incident.

## Daily and weekly routine
* Read the daily security digest.
* Weekly: Security centre (failed sign-ins, blocked IPs, active sessions), unscanned uploads on the dashboard.
* Quarterly: review users and roles, remove leavers, run a restore drill, record it in Compliance.

## Official emblem
*Official emblem* in the admin menu (super-admin, content manager). Upload a transparent PNG at least
256 px tall (JPEG/WebP also accepted; SVG is refused for security). The file is malware-scanned, re-encoded
and goes live immediately in the header, footer, search-engine data and social previews. Fill in the
alternative text (e.g. "Harish-Chandra Research Institute emblem"). The last ten emblems are kept;
*Restore* re-activates one. *Remove emblem* shows the built-in placeholder. Every change is in the audit log.

## Redirects
Content → Redirects. Use *Permanent (301)* when a page moves, *Gone (410)* when it is withdrawn. Hit counts show whether old links are still in use.
