#!/usr/bin/env python3
"""Polite read-only crawler for the live HRI website (fallback when no legacy DB dump is available).

Usage:  python3 -I tools/scrape_live_site.py OUT_DIR [--base http://www.hri.res.in] [--delay 0.5]

Writes OUT_DIR/data.json and OUT_DIR/photos/{Discipline}/{slug}.jpg, which are then loaded with
`php artisan hri:import-legacy-json OUT_DIR`.

Policy:
  * Residential telephone numbers are NEVER collected (DPDP Act 2023 / data minimisation).
  * PDF and other binary documents are never downloaded or opened; only their link URLs are kept.
  * Only public pages are fetched, one at a time, with a delay between requests.
"""
import hashlib
import html
import http.client
import json
import os
import re
import sys
import time
import urllib.error
import urllib.parse
import urllib.request

UA = "HRI-migration/1.0 (website modernisation import)"
DISCIPLINES = ["Mathematics", "Physics"]
GROUPS = ["fac", "adjunct-fac", "visit-fac", "pdf", "grad-stu", "msc-stu"]


class Crawler:
    """One persistent HTTP connection per host (keep-alive), short timeouts with retries, and an on-disk
    cache so an interrupted crawl resumes without re-fetching."""

    def __init__(self, base, delay, cache):
        self.base, self.delay, self.cache, self.log, self.conns = base.rstrip("/"), delay, cache, [], {}
        os.makedirs(cache, exist_ok=True)

    def _conn(self, scheme, host):
        key = (scheme, host)
        if key not in self.conns:
            cls = http.client.HTTPSConnection if scheme == "https" else http.client.HTTPConnection
            self.conns[key] = cls(host, timeout=10)
        return self.conns[key]

    def get(self, path, binary=False, _hops=0):
        url = path if path.startswith("http") else self.base + path
        if re.search(r"\.pdf($|\?)", url, re.I):
            return None
        cfile = os.path.join(self.cache, hashlib.sha1(url.encode()).hexdigest())
        if os.path.exists(cfile):
            with open(cfile, "rb") as f:
                data = f.read()
            if data == b"\0":
                return None
            return data if binary else data.decode("utf-8", "replace")
        u = urllib.parse.urlsplit(url)
        target = (u.path or "/") + ("?" + u.query if u.query else "")
        err = None
        for attempt in range(4):
            time.sleep(self.delay * (1 + 3 * attempt))
            c = self._conn(u.scheme, u.netloc)
            try:
                c.request("GET", target, headers={"User-Agent": UA, "Connection": "keep-alive"})
                r = c.getresponse()
                data = r.read()
            except (OSError, http.client.HTTPException) as e:
                c.close()
                self.conns.pop((u.scheme, u.netloc), None)
                err = e
                continue
            if r.status in (301, 302, 303, 307, 308) and _hops < 3:
                loc = urllib.parse.urljoin(url, r.getheader("Location", ""))
                if urllib.parse.urlsplit(loc).netloc not in ("www.hri.res.in", "hri.res.in"):
                    return None
                return self.get(loc, binary, _hops + 1)
            ok = r.status == 200 and (binary or "html" in (r.getheader("Content-Type") or ""))
            with open(cfile, "wb") as f:
                f.write(data if ok else b"\0")
            if not ok:
                self.log.append(f"{url}: HTTP {r.status}")
                return None
            return data if binary else data.decode("utf-8", "replace")
        self.log.append(f"{url}: {err}")
        print("  !", url, err, file=sys.stderr, flush=True)
        return None


def norm(s):
    s = re.sub(r"<!--.*?-->", "", s, flags=re.S)
    return re.sub(r"\s+", " ", s)


def text(s):
    s = re.sub(r"<br\s*/?>", " ", s or "", flags=re.I)
    return re.sub(r"\s+", " ", html.unescape(re.sub(r"<[^>]+>", " ", s))).strip()


def main_block(s):
    i = s.find('<div class="main">')
    if i < 0:
        return ""
    j = s.find("<footer", i)
    return s[i: j if j > 0 else None]


def email(s):
    s = text(s).replace(" ", "")
    s = re.sub(r"\[at\]|\(at\)", "@", s, flags=re.I).replace("[dot]", ".")
    return s if re.fullmatch(r"[^@\s]+@[^@\s]+\.[a-z]{2,}", s, re.I) else (s + "@hri.res.in" if re.fullmatch(r"[a-z0-9._-]+", s, re.I) else None)


def phone(s):
    s = text(s)
    return s if re.search(r"\d{3,}", s) else None


def parse_listing(s):
    out = []
    for block in re.findall(r'<table class="members_profile.*?</table>', s, re.S):
        a = re.search(r'class="member_name"[^>]*>\s*<a[^>]*href="([^"]+)"[^>]*>(.*?)</a>', block, re.S)
        if not a:
            continue
        slug = a.group(1).rstrip("/").split("/")[-1]
        item = {"slug": slug, "name": text(a.group(2)), "href": a.group(1)}
        d = re.search(r'class="member_dept"[^>]*>(.*?)</p>', block, re.S)
        item["dept"] = text(d.group(1)) if d else None
        img = re.search(r'<img[^>]*src="([^"]+)"', block)
        item["photo"] = img.group(1) if img else None
        for label, val in re.findall(r'<strong class="data_head">(.*?)</strong>(.*?)</li>', block, re.S):
            label = text(label).rstrip(":").strip().lower()
            if label.startswith("office"):
                item["room"] = text(val) or None
            elif "phone" in label and "off" in label:
                item["phone_office"] = phone(val)
            elif label.startswith("email"):
                item["email"] = email(val)
            elif label.startswith("url"):
                h = re.search(r'href="([^"]+)"', val)
                item["url"] = h.group(1).strip() if h else (text(val) or None)
            # "Phone (Res)" intentionally ignored.
        out.append(item)
    return out


def parse_profile(s):
    m = main_block(s)
    p = {}
    for label, val in re.findall(r"<li>\s*<strong>(.*?)</strong>(.*?)</li>", m.split('class="publications"')[0], re.S):
        label = text(label).rstrip(":").strip().lower()
        if label == "designation":
            p["designation"] = text(val)
        elif label == "section":
            p["section"] = text(val)
        elif label == "email":
            p["email"] = email(val)
        elif label == "room":
            p["room"] = text(val) or None
        elif label == "phone office":
            p["phone_office"] = phone(val)
        elif label == "webpage":
            h = re.search(r'href="([^"]+)"', val)
            p["url"] = h.group(1).strip() if h else None
        elif label in ("research area", "research areas", "research interests", "area of research"):
            p["research_area"] = text(val)
        # "Phone Residence" intentionally ignored.
    pubs = []
    for li in re.findall(r"<li>(.*?)</li>", m.split('class="publications"')[1] if 'class="publications"' in m else "", re.S):
        t = re.search(r"<strong>(.*?)</strong>", li, re.S)
        if not t:
            continue
        link = re.search(r'href="([^"]+)"', t.group(1))
        au = re.search(r'class="authors"[^>]*>(.*?)</span>', li, re.S)
        jn = re.search(r'class="journal_name"[^>]*>(.*?)</span>', li, re.S)
        ax = re.search(r"arXiv:\s*<a[^>]*>(.*?)</a>", li, re.S)
        tail = text(re.sub(r"<(strong|span|em)[^>]*>.*?</\1>", " ", li, flags=re.S))
        yr = re.findall(r"\b(19[5-9]\d|20[0-4]\d)\b", tail) or re.findall(r"\b(19[5-9]\d|20[0-4]\d)\b", text(li))
        arx = text(ax.group(1)).replace("arXiv:", "").strip() if ax else None
        pubs.append({
            "title": text(t.group(1)), "url": link.group(1) if link else None,
            "authors": text(au.group(1)) if au else None, "journal": text(jn.group(1)) if jn else None,
            "arxiv": arx if arx and re.fullmatch(r"[\w./-]{4,40}", arx) else None,
            "year": int(yr[-1]) if yr else None, "to_appear": "to appear" in tail.lower(),
        })
    p["publications"] = pubs
    return p


def parse_tele(s):
    m = main_block(s)
    rows, section, category = [], None, None
    for tok in re.finditer(r"<h2[^>]*>(.*?)</h2>|<h3[^>]*>(.*?)</h3>|<tr>(.*?)</tr>", m, re.S):
        if tok.group(1) is not None:
            section, category = text(tok.group(1)), None
        elif tok.group(2) is not None:
            category = text(tok.group(2))
        else:
            cells = re.findall(r"<td[^>]*>(.*?)</td>", tok.group(3), re.S)
            if len(cells) < 5 or not text(cells[0]):
                continue
            a = re.search(r'href="([^"]+)"', cells[0])
            rows.append({
                "section": section, "category": category, "name": text(cells[0]),
                "slug": a.group(1).rstrip("/").split("/")[-1] if a else None,
                "designation": text(cells[1]) or None, "email": email(cells[2]) if text(cells[2]) else None,
                "room": text(cells[3]) or None, "phone_office": phone(cells[4]),
                # cells[5] = residence phone: intentionally not collected.
            })
    return rows


def parse_table_rows(s):
    return [[text(c) for c in re.findall(r"<td[^>]*>(.*?)</td>", r, re.S)] + [re.findall(r'href="([^"]+)"', r)]
            for r in re.findall(r"<tr>(.*?)</tr>", main_block(s), re.S)]


def parse_news(s):
    out = []
    for li in re.findall(r"<li>\s*(<h3 class=\"news-headline.*?)</li>", main_block(s), re.S):
        h = re.search(r"<h3[^>]*>(.*?)</h3>", li, re.S)
        head = text(h.group(1)).rstrip(": ").strip()
        body = text(re.sub(r"<h3.*?</h3>", "", li, flags=re.S))
        links = re.findall(r'href="([^"]+)"', li)
        date = None
        dm = re.match(r"(\d{1,2}[-/ ][A-Za-z]{3,9}[-/ ]\d{4}|\d{1,2}[-/]\d{1,2}[-/]\d{4})\s*:\s*(.*)", head)
        if dm:
            date, head = dm.group(1), dm.group(2)
        body = re.sub(r"\s*Click here( for more details)?\.?\s*$", "", body).strip()
        out.append({"title": head, "date": date, "body": None if body == head else body, "links": links})
    return out


def main():
    args = sys.argv[1:]
    if not args:
        sys.exit(__doc__)
    out = args[0]
    base = args[args.index("--base") + 1] if "--base" in args else "http://www.hri.res.in"
    delay = float(args[args.index("--delay") + 1]) if "--delay" in args else 0.5
    c = Crawler(base, delay, os.path.join(out, "cache"))
    os.makedirs(os.path.join(out, "photos"), exist_ok=True)
    data = {"source": base, "fetched_at": time.strftime("%Y-%m-%dT%H:%M:%S%z"), "people": {}, "alumni": {}, "meetings": {},
            "tele": [], "news": [], "news_archive": [], "awards": [], "felicitation": [], "tenders": [], "tenders_archive": []}

    print("telephone directory")
    s = c.get("/tele-directory/")
    data["tele"] = parse_tele(norm(s)) if s else []

    profiles = {}
    for d in DISCIPLINES:
        for g in GROUPS:
            print("listing", d, g, flush=True)
            s = c.get(f"/people/{d}/{g}/")
            items = parse_listing(norm(s)) if s else []
            for it in items:
                it.update(discipline=d, group=g)
            data["people"].setdefault(d, {})[g] = items
            for it in items:
                key = (d, it["slug"])
                if key in profiles:
                    continue
                s = c.get(f"/people/{d}/{it['slug']}")
                profiles[key] = parse_profile(norm(s)) if s else {}
                if it.get("photo") and not it["photo"].endswith(("noimage.jpg", "no-image.jpg")):
                    img = c.get(it["photo"], binary=True)
                    if img and img[:3] == b"\xff\xd8\xff" or (img and img[:8] == b"\x89PNG\r\n\x1a\n"):
                        ext = "png" if img[:4] == b"\x89PNG" else "jpg"
                        os.makedirs(os.path.join(out, "photos", d), exist_ok=True)
                        with open(os.path.join(out, "photos", d, f"{it['slug']}.{ext}"), "wb") as f:
                            f.write(img)
                        it["photo_file"] = f"photos/{d}/{it['slug']}.{ext}"
    data["profiles"] = {f"{d}/{slug}": p for (d, slug), p in profiles.items()}

    for d in DISCIPLINES:
        print("alumni / meetings", d)
        s = c.get(f"/academics/{d.lower()}/alumni/")
        data["alumni"][d] = [{"name": r[1], "duration": r[2] if len(r) > 3 else None} for r in (parse_table_rows(norm(s)) if s else []) if len(r) >= 3 and r[1]]
        s = c.get(f"/academics/{d.lower()}/activities/all/meetings/")
        data["meetings"][d] = [{"name": r[1], "start": r[2], "end": r[3], "url": (r[4] or [None])[0]} for r in (parse_table_rows(norm(s)) if s else []) if len(r) >= 5 and r[1]]

    print("news / awards / archives / seminars / tenders")
    for key, path in [("news", "/news/"), ("news_archive", "/archives/?news"), ("awards", "/awards/")]:
        s = c.get(path)
        data[key] = parse_news(norm(s)) if s else []
    s = c.get("/seminars/")
    data["felicitation"] = [{"title": r[1], "speaker": r[2], "date": r[3]} for r in (parse_table_rows(norm(s)) if s else []) if len(r) >= 4 and r[1]]
    for key, path in [("tenders", "/tenders/"), ("tenders_archive", "/archives/?tenders")]:
        s = c.get(path)
        data[key] = [{"cells": r[:-1], "links": r[-1]} for r in (parse_table_rows(norm(s)) if s else []) if len(r) > 2 and any(r[:-1])]

    data["errors"] = c.log
    with open(os.path.join(out, "data.json"), "w", encoding="utf-8") as f:
        json.dump(data, f, ensure_ascii=False, indent=1)
    n = sum(len(v) for d in data["people"].values() for v in d.values())
    print(f"done: {n} listed people, {len(profiles)} profiles, {len(data['tele'])} directory rows, {len(data['news'])} news, errors={len(c.log)}")


if __name__ == "__main__":
    main()
