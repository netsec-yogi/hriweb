# 7. Compliance readiness checklist

**Status key:** ✅ implemented in code · 🟡 implemented, needs evidence or configuration on the server · ⬜ organisational action for HRI.
This is a readiness checklist, **not a certification**. No compliance logo or badge is to be shown on the site
until the corresponding audit certificate has been issued to HRI.

## 7.1 GIGW 3.0 (Guidelines for Indian Government Websites and Apps)
| Requirement | Status | Where |
|---|---|---|
| Government identity: name of the ministry/department, national emblem usage per policy | 🟡 | Top bar shows "Government of India · Department of Atomic Energy". Add the official HRI emblem file (`public/images/hri-logo.svg`) |
| Bilingual (Hindi/English), language switch on every page | 🟡 | `/hi/` mirrors imported (23 pages); switch in the header; translation completeness is an editorial task |
| Mandatory pages: About, Contact, Feedback, Help, Sitemap, Terms, Privacy, Copyright, Hyperlinking, Disclaimer, Accessibility statement | 🟡 | Imported legacy pages. Help, Hyperlinking policy and Accessibility statement are seeded as **drafts** (`GigwPagesSeeder`) and linked from the footer: review and publish them |
| Content Archival Policy, Content Contribution/Moderation/Approval Policy (CMAP), Content Review Policy | ⬜ / ✅ | Workflow enforces CMAP technically; publish the policy documents |
| "Last updated" date on pages | ✅ | Real modification date (replaces the old "today" date) |
| Search, sitemap, breadcrumbs | ✅ | |
| RTI, tenders (CPPP link), citizen charter, grievance | 🟡 | RTI and tenders preserved; add the CPPP/GeM link and grievance page |
| National Portal (india.gov.in) link | ✅ | Footer |
| Web Information Manager named, with contact | ⬜ | Fill in `/web-info/` |
| Security audit before hosting, and after major changes | ⬜ | CERT-In empanelled auditor; record under Compliance |

## 7.2 Accessibility: WCAG 2.2 AA (as adopted by GIGW 3.0 / IS 17802)
| Criterion | Status |
|---|---|
| 1.1.1 Non-text content: alt text required on gallery/image blocks; decorative SVGs `aria-hidden` | ✅ |
| 1.3.1 Info and relationships: semantic landmarks, headings, table `scope`/`caption`, labelled forms | ✅ |
| 1.4.3 Contrast: token pairs verified (ink/paper 15:1, muted 5.6:1, gold 5.8:1, gold-bright on ink 7.1:1) | ✅ |
| 1.4.10 Reflow / 1.4.4 Resize: fluid layout to 320 px, rem-based type | ✅ |
| 2.1.1 Keyboard: disclosure menus, no hover-only behaviour, Escape closes and returns focus | ✅ |
| 2.2.2 Pause/stop/hide: legacy `<marquee>` stripped at import; no auto-advancing carousels | ✅ |
| 2.4.1 Bypass blocks: skip link | ✅ |
| 2.4.7 / 2.4.11 Focus visible and not obscured: 3 px high-contrast focus ring; scroll padding below the sticky header | ✅ |
| 2.5.8 Target size: at least 24×24 px controls | ✅ |
| 3.1.1 / 3.1.2 Language of page/parts: `lang` on `<html>`, Hindi passages marked `lang="hi"` | ✅ |
| 3.3.1 / 3.3.2 Error identification, labels: `aria-invalid`, `role="alert"` errors | ✅ |
| 4.1.3 Status messages: `aria-live` for results, flash messages, builder reordering | ✅ |
| Reduced motion respected | ✅ |
| Accessible PDFs | ⬜ | Legacy PDFs are scans in many cases; prioritise forms, notices and the prospectus for remediation |
| Independent audit with screen readers (NVDA, JAWS, TalkBack) | ⬜ | |

## 7.3 CERT-In and Government of India security
| Requirement | Status |
|---|---|
| Incident reporting within 6 h; point of contact designated | 🟡 Runbook in 06 §5; designate the PoC |
| Log retention ≥ 180 days in India | ✅ 400 days security log, login events 400 days; 🟡 ship to central log store |
| NTP synchronisation with NIC/NPL | 🟡 |
| Annual third-party VAPT by a CERT-In empanelled auditor; safe-to-host certificate | ⬜ |
| NIC/MeitY website security guidelines: HTTPS, no directory listing, no default pages, secure headers, admin restricted by IP | ✅ |
| Guidelines on Information Security Practices for Government Entities (CERT-In, June 2023): MFA for privileged access, least privilege, patching, backups, logging | ✅ / 🟡 |
| DPDP Act 2023: data minimisation, purpose limitation | ✅ No residential numbers; e-mail obfuscation; no tracking cookies; 🟡 privacy notice to be updated |

## 7.4 International
| Standard | Readiness |
|---|---|
| OWASP Top 10 (2021) | ✅ See 04 §4.2 |
| OWASP ASVS 4.0.3 Level 2 | 🟡 V2 (auth), V3 (session), V4 (access), V5 (validation), V7 (logging), V12 (files), V14 (config) addressed; a formal ASVS self-assessment should be filed under Compliance |
| ISO/IEC 27001:2022 Annex A | 🟡 Technical controls 8.2, 8.3, 8.5, 8.9, 8.13, 8.15, 8.16, 8.24, 8.25, 8.28 supported; the ISMS (policies, risk register, management review) is an organisational programme |
| ISO/IEC 27701 | ⬜ Privacy information management; build on the DPDP work |
| Secure SDLC | ✅ Code review via pull requests, CI security gates, dependency audit, secret scanning, tests for every security control |

## 7.5 Evidence store
Admin → **Compliance records** holds: security audits, VAPT reports, CERT-In incidents, incident-response records,
checklists, accessibility audits, dependency audits, patches, backup/DR tests, policies and risk records, each with
severity, due date, owner and a reference number. Attach reports through Admin → Documents (private).
