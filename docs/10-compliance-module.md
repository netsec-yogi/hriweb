# 10. Website Compliance & Certifications module

Admin Portal → **Compliance & certifications** (`/admin-portal/compliance`). Public page: `/website-compliance/`. Footer: "Standards & Compliance".

## Two statuses, never linked
| Status | Meaning | How it is set |
|---|---|---|
| **Compliance status**: Not yet verified / Implementation in progress / **Compliant** | HRI has implemented the standard and checked it itself (a self-declaration) | "Record internal verification". This is refused while any mandatory or conditional requirement is still open. It needs `compliance.verify` and a fresh authenticator code. |
| **Certification status**: None / Assessment in progress / **Assessed** / **Certified** / Withdrawn | A certificate or formal assessment issued by an authorised body | "Record certification status". It needs `compliance.certify`, a fresh authenticator code, a certificate PDF uploaded as evidence, a reference number, the certifying body, the date and the approver. |

The application never derives one from the other. Automated checks never change either status.

## Footer and public page
- Both are built only from **published snapshots**; nothing is hardcoded.
- **Manual mode** (the default): changes appear only after "Publish" (`compliance.publish`).
- **Automatic mode**: saved changes go live immediately. Only a publisher can switch a record to automatic.
- **Footer groups:** Certified by · Assessed against · Compliant with · Assessment in progress.
- **Expiry:** a certificate past its expiry date leaves the "Certified" group automatically.
- **Certification marks:** a mark is shown only for a valid certificate, and only when an authorisation reference is recorded.
- **Never public:** internal remarks, approvals, evidence and findings.

## Roles
| Role | Can |
|---|---|
| Compliance Administrator (`compliance-admin`) | Everything in the module |
| Compliance Reviewer (`compliance-reviewer`) | View, review requirements, record internal verification, view evidence |
| Security Administrator | Edit the register, manage evidence and findings; cannot verify, certify or publish |
| Content Administrator (`content-manager`) | View; edit public wording, order and visibility |
| Super Administrator | Everything |

Every change is written to the append-only audit log (user, time, IP, before and after values) and to the record's version history. Evidence files are private, malware-scanned, SHA-256 fingerprinted and versioned (never overwritten). Every download is audited.

## Automated checks
`php artisan hri:compliance-check` runs every night at 02:30 IST, and on demand ("Run now"). It checks:
- availability;
- HTTPS and HSTS;
- the TLS certificate;
- security headers;
- the sitemap;
- HTML parse errors;
- a WCAG subset;
- basic SEO;
- broken internal links;
- content freshness;
- image alt text;
- composer and npm audits.

Links under `/~` are skipped, because nginx proxies them (`HRI_CHECK_SKIP_LINKS`). Content checks need SSR running (`hri-ssr`). Without it they fail with an explicit message.

## First steps for HRI
1. Review each standard's requirements. The seeded statuses are the developers' assessment, and every requirement shows "Not reviewed" until a reviewer confirms it.
2. Close the open mandatory items (the dashboard shows 54 at hand-over: named officers, policies, the CERT-In audit, the DPDP notice and others).
3. Record internal verification for GIGW 3.0, WCAG 2.2 AA and OWASP ASVS, then publish them. Only then do they appear in the footer under "Compliant with".
4. When a certificate is obtained (for example STQC, or the CERT-In empanelled audit), upload it as evidence and record it.

## Legacy files
Run `hri:sync-legacy-assets` against the **live server's current web root**, not the OLD_code snapshot. About 20 recent recruitment PDFs linked from /advertisements/ exist only on the live server.
