#!/usr/bin/env python3
"""Inventory the legacy HRI web root. Usage: python3 -I legacy_inventory.py OLD_ROOT OUT_DIR
Produces url-inventory.csv (every public URL path and how it is preserved) and
static-pages.json (path -> fragment file) consumed by `php artisan hri:import-legacy-pages`.
PDFs are listed by name only; their contents are never opened."""
import csv, json, os, re, sys
root, out = sys.argv[1], sys.argv[2]
BACKUP = re.compile(r'(\.(bak|save|old|orig|php-[^/]+|html-[^/]+|z)$)|(just[-=_]?prev|-old|-bak|upto|from-\d|-orig)', re.I)
UNSAFE_DIRS = ('phpMyAdmin', 'sanjai-hello-test', 'bgplg', 'web-admin', 'webadmin', '_includes', 'includes', 'lib', 'licenses')
DYNAMIC = {  # legacy dirs backed by the database -> new controller
 'news': 'NewsController', 'news_hi': 'NewsController', 'events': 'EventController', 'talks': 'TalkController',
 'seminars': 'TalkController', 'colloquia': 'TalkController', 'tenders': 'TenderController', 'tele-directory': 'DirectoryController',
 'people': 'PeopleController', 'foundation-day': 'TalkController', 'triveni': 'TalkController', 'mehta': 'TalkController',
 'harish-chandra': 'TalkController', 'sitemap': 'SitemapController', 'archives': 'NewsController', 'awards': 'NewsController'}
rows, static = [], {}
for d, dirs, files in os.walk(root):
    rel = os.path.relpath(d, root).replace(os.sep, '/')
    rel = '' if rel == '.' else rel
    top = rel.split('/')[0] if rel else ''
    dirs[:] = [x for x in dirs if not x.startswith('.')]
    url = '/' + (rel + '/' if rel else '')
    for f in files:
        p = (rel + '/' if rel else '') + f
        ext = f.rsplit('.', 1)[-1].lower() if '.' in f else ''
        if top in UNSAFE_DIRS or f in ('index.html',) and rel == '':
            act = 'remove-from-docroot'
        elif BACKUP.search(f) or ext in ('php-bak',) or ('.php' in f and not f.endswith('.php')):
            act = 'remove-backup-file'
        elif f.endswith('.inc.php') or f.endswith('.html.php'):
            act = 'internal-include (not routable)'
        elif ext in ('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'png', 'jpg', 'jpeg', 'gif', 'ico', 'svg', 'webp', 'txt', 'zip'):
            act = 'serve-as-static-asset (same URL)'
        elif ext in ('css', 'js', 'mo', 'md', 'htaccess'):
            act = 'superseded-by-new-build'
        elif f == 'index.php':
            continue
        else:
            act = 'review'
        rows.append({'url': '/' + p, 'kind': 'file', 'action': act, 'target': '/' + p if act.startswith('serve') else ''})
    if 'index.php' in files and top not in UNSAFE_DIRS:
        src = open(os.path.join(d, 'index.php'), encoding='utf-8', errors='replace').read()
        incs = [i for i in re.findall(r"include\s*\(?\s*'([^'$]+\.html\.php)'", src) if '/' not in i]
        if not incs:  # Hindi pages include via a $filename variable: fall back to the directory's single fragment
            frags = [f for f in files if f.endswith('.html.php')]
            if len(frags) == 1:
                incs = frags
        title = (re.search(r"\$pagetitle\s*=\s*['\"]([^'\"]+)", src) or [None, ''])[1]
        lang = 'hi' if rel.endswith('/hi') or rel == 'hi' or '/hi/' in rel else 'en'
        if top in DYNAMIC or 'pdo' in src.lower() or 'db.inc' in src:
            act, tgt = 'dynamic-route', DYNAMIC.get(top, 'review')
        elif len(incs) == 1:
            frag = os.path.join(rel, incs[0]) if rel else incs[0]
            fp = os.path.join(root, frag)
            fsrc = open(fp, encoding='utf-8', errors='replace').read() if os.path.exists(fp) else None
            if fsrc is None:
                act, tgt = 'placeholder ("coming soon" shared include)', 'pages.path=' + url
            elif '<?' in fsrc:
                act, tgt = 'dynamic-route', 'review (fragment contains PHP)'
            else:
                act, tgt = 'import-as-cms-page', 'pages.path=' + url
                static[url] = {'fragment': frag, 'title': title, 'locale': lang}
        else:
            act, tgt = 'review', ''
        rows.append({'url': url, 'kind': 'page', 'action': act, 'target': tgt})
rows.sort(key=lambda r: (r['kind'] != 'page', r['url']))
with open(os.path.join(out, 'url-inventory.csv'), 'w', newline='') as fh:
    w = csv.DictWriter(fh, fieldnames=['url', 'kind', 'action', 'target']); w.writeheader(); w.writerows(rows)
json.dump(static, open(os.path.join(out, 'static-pages.json'), 'w'), indent=1, sort_keys=True)
from collections import Counter
print(Counter((r['kind'], r['action']) for r in rows))
