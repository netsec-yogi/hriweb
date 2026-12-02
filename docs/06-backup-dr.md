# 6. Backup, rollback and disaster recovery

| Item | Target |
|---|---|
| RPO (max data loss) | 24 h (nightly), 0 h for planned changes (pre-migration backup) |
| RTO (time to restore service) | 4 h |
| Retention | 35 daily on-host; 12 monthly off-site (immutable) |

## 1. What is backed up
`deploy/scripts/backup.sh`: `mysqldump --single-transaction` of `hri_web`, plus `storage/app/{public,private}` (uploads),
compressed (zstd), **encrypted with `age`** to a public key whose private key is held offline by the IT officer and the
Registrar (sealed envelope), SHA-256 manifest, copied off-site with `rclone --immutable` to storage located in India.
Also back up: `/srv/hri/shared/.env` (encrypted, separately), `/srv/hri/legacy-public/` (once, it does not change),
the Git repository (mirrored).

Cron: `30 1 * * * hri /srv/hri/bin/backup.sh` and `0 2 1 * * hri /srv/hri/bin/backup.sh monthly-$(date +\%Y\%m)`.

## 2. Restore drill (quarterly, recorded under Admin → Compliance → *Backup / DR test*)
```bash
age -d -i /secure/backup.key db-<tag>.sql.zst.age | zstd -d | mysql -u root hri_web_restore
age -d -i /secure/backup.key files-<tag>.tar.zst.age | zstd -d | tar -C /srv/hri/shared/storage/app -xf -
sha256sum -c SHA256SUMS-<tag>
```
Point a staging release at `hri_web_restore`, run `php artisan test` and the URL replay, and record the time taken.

## 3. Failed release
1. `deploy.sh --rollback` (switches to the previous code, about 5 s).
2. If migrations ran: `php artisan down`, restore `db-pre-migrate-<ts>`, `php artisan up`.
3. Record the incident in Admin → Compliance → *Incident response*.

## 4. Total server loss
Provision from §5.3 of 05-deployment.md, restore the latest backup and `.env`, `hri:sync-legacy-assets`, re-issue TLS,
switch DNS (TTL kept at 300 s). Admins keep their 2FA, because the secrets are in the database, encrypted with `APP_KEY`.
**Losing APP_KEY means every admin must re-enrol 2FA**, so keep it in the offline escrow.

## 5. Security incident (CERT-In)
CERT-In Directions (28 Apr 2022) require reporting of specified incidents **within 6 hours** of noticing them
(incident@cert-in.org.in), logs retained for 180 days within India, and synchronised clocks.
1. Contain: enable maintenance mode, or remove the attacker's network range and revoke all sessions (Security centre).
2. Preserve evidence: copy `storage/logs/`, Nginx logs and a DB snapshot before changing anything.
3. Report to CERT-In and the DAE CISO within 6 hours; open a *CERT-In reportable incident* record with the ticket number.
4. Eradicate, restore from a known-good backup if needed, rotate `APP_KEY` (forces 2FA re-enrolment), DB and SMTP passwords.
5. Post-incident review recorded in Compliance.
