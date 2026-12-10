// Responsive layout regression check.
//   npm i -D puppeteer-core   (once; uses the system Chrome)
//   BASE=http://localhost:8080 CHROME=/usr/bin/google-chrome node tests/responsive/check-overflow.mjs [extra paths…]
// Fails (exit 1) if, at any viewport width, the page scrolls horizontally or a header/footer
// element extends beyond the viewport, or the mobile menu button stops opening the menu.
import puppeteer from 'puppeteer-core';

const BASE = process.env.BASE ?? 'http://localhost:8080';
const WIDTHS = [320, 360, 375, 390, 667, 768, 1024, 1366, 1920];
const PATHS = [
    '/', '/hi/', '/about/', '/people/Mathematics', '/people/Physics',
    '/news/', '/events/', '/talks/', '/tenders/', '/website-compliance/', '/web-info/', '/search?q=physics',
    ...process.argv.slice(2),
];

const browser = await puppeteer.launch({ executablePath: process.env.CHROME ?? '/usr/bin/google-chrome', headless: true, args: ['--no-sandbox'] });
const page = await browser.newPage();
const failures = [];

// Add one person and one news item discovered from the listing pages.
async function discover(listPath, prefix) {
    await page.setViewport({ width: 1366, height: 900 });
    await page.goto(BASE + listPath, { waitUntil: 'networkidle0' });
    return page.evaluate((p) => [...document.querySelectorAll(`main a[href^="${p}"]`)].map((a) => new URL(a.href).pathname).find((h) => h !== p && h.split('/').length > p.split('/').length + 0), prefix);
}
for (const [l, p] of [['/people/Mathematics', '/people/Mathematics/'], ['/news/', '/news/']]) {
    const found = await discover(l, p);
    if (found) PATHS.push(found);
}

for (const path of PATHS) {
    for (const w of WIDTHS) {
        await page.setViewport({ width: w, height: 800 });
        const res = await page.goto(BASE + path, { waitUntil: 'networkidle0' });
        if (!res || res.status() >= 400) { failures.push(`${path} @${w}: HTTP ${res?.status()}`); break; }
        const r = await page.evaluate(() => {
            const de = document.documentElement, vw = de.clientWidth, out = [];
            // Is the element's overflow clipped by an ancestor (e.g. decorative artwork in overflow-hidden)?
            const clipped = (el) => { for (let a = el.parentElement; a && a !== document.body; a = a.parentElement) { const o = getComputedStyle(a); if (o.overflowX !== 'visible') { const r = a.getBoundingClientRect(); if (r.right <= vw + 0.5 && r.left >= -0.5) return true; } } return false; };
            if (de.scrollWidth > vw) {
                // Name the outermost element(s) causing it.
                const cause = [...document.querySelectorAll('body *')].filter((e) => { const b = e.getBoundingClientRect(); return b.width && b.right > vw + 0.5 && !e.closest('svg') && !clipped(e) && !(e.parentElement && e.parentElement.getBoundingClientRect().right > vw + 0.5); }).slice(0, 3)
                    .map((e) => `<${e.tagName.toLowerCase()} class="${String(e.className?.baseVal ?? e.className).slice(0, 80)}">`);
                out.push(`page scrollWidth ${de.scrollWidth} > ${vw}; caused by ${cause.join(', ') || '?'}`);
            }
            for (const el of document.querySelectorAll('header *, footer *, [data-topbar] *')) {
                const b = el.getBoundingClientRect(), cs = getComputedStyle(el);
                if (!b.width || cs.visibility === 'hidden' || el.closest('.sr-only,[hidden]') || (el.closest('svg') && el.tagName !== 'svg') || clipped(el)) continue;
                if (b.right > vw + 0.5 || b.left < -0.5) out.push(`<${el.tagName.toLowerCase()} class="${el.className?.baseVal ?? el.className}"> spans ${Math.round(b.left)}–${Math.round(b.right)} (viewport ${vw})`);
            }
            return out.slice(0, 5);
        });
        r.forEach((m) => failures.push(`${path} @${w}: ${m}`));
        if (w < 1280) {
            const ok = await page.evaluate(async () => {
                const b = document.querySelector('button[aria-controls="mobile-nav"]');
                if (!b) return false;
                b.click(); await new Promise((r) => setTimeout(r, 50));
                const open = getComputedStyle(document.getElementById('mobile-nav')).display !== 'none';
                b.click();
                return open;
            });
            if (!ok) failures.push(`${path} @${w}: mobile menu did not open`);
        }
    }
}
await browser.close();
console.log(`${PATHS.length} pages × ${WIDTHS.length} widths checked`);
if (failures.length) { console.error(failures.join('\n')); process.exit(1); }
console.log('OK: no horizontal overflow');
