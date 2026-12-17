"""Reconcile the approved HTML products with the owner's product sheet.

Run: python -I scripts/import/reconcile.py
Writes scripts/import/data/products.json (import input) and docs/PRODUCT_RECONCILIATION.md (report).
Rules (owner, 2026-12-17): sheet wins for commercial data of matched products; empty sheet cells never overwrite
HTML data; HTML-only products become drafts without prices (HTML prices are marked MOCK in the source);
nothing is invented.
"""
import glob, html, json, os, re, zipfile

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
SRC = os.path.join(ROOT, 'source', 'Atmocare-main')
IMGZIP = os.path.join(ROOT, 'source', 'product-images', 'Scent Solutions')

def text(s):
    return html.unescape(re.sub(r'<[^>]+>', '', s or '')).strip()

def one(pat, s, flags=re.S):
    m = re.search(pat, s, flags)
    return m.group(1) if m else ''

def money(s):
    m = re.search(r'[\d,]+(?:\.\d+)?', text(s))
    return float(m.group(0).replace(',', '')) if m else None

def parse_html(path):
    t = open(path, encoding='utf8').read()
    info = one(r'<div class="pd__inner"(.*?)<section class="section pd-specs"', t) or t
    crumbs = re.findall(r'<li><a href="[^"]*">([^<]*)</a></li>', one(r'<nav class="breadcrumb[^"]*"[^>]*>(.*?)</nav>', t))
    desc = one(r'<div class="pd-info__desc">(.*?)</div>', info)
    colours = [dict(name=html.unescape(n), key=k, hex=h) for n, k, h in re.findall(
        r'name="colour" value="([^"]*)" data-colour="([^"]*)"[^>]*><span class="pd-swatch__dot" style="--swatch: (#[0-9A-Fa-f]+)', info)]
    gallery = [dict(src=s, alt=html.unescape(a), colour=c) for s, a, c in re.findall(
        r'data-thumb="([^"]+)" data-alt="([^"]*)"(?: data-colour="([^"]*)")?', info)]
    if not gallery:
        m = re.search(r'<img class="pd-gallery__img" src="([^"]+)" alt="([^"]*)"', info)
        if m:
            gallery = [dict(src=m.group(1), alt=html.unescape(m.group(2)), colour='')]
    notes = {}
    for head, body in re.findall(r'<summary class="pd-notes__head">(\w+) Notes.*?</summary>(.*?)</details>', t, re.S):
        notes[head.lower()] = [dict(name=html.unescape(n), image=i) for i, n in re.findall(
            r'(?:<img src="([^"]*)"[^>]*>\s*</span>\s*)?<span class="pd-note__name">([^<]*)</span>', body)]
    specs = [dict(label=text(a), value=text(b)) for a, b in re.findall(r'<div class="pd-specs__row"><dt>(.*?)</dt><dd>(.*?)</dd></div>', t)]
    badges = [text(b) for b in re.findall(r'<span class="shop-card__badge[^"]*">(.*?)</span>', one(r'<div class="pd-gallery__stage">(.*?)</div>', info))]
    return dict(
        file=os.path.basename(path),
        slug=os.path.basename(path)[8:-5],
        name=text(one(r'<h1 class="pd-info__title[^"]*"[^>]*>(.*?)</h1>', info)),
        category=crumbs[2] if len(crumbs) > 2 else '',
        type_line=text(one(r'<p class="pd-info__type[^"]*">(.*?)</p>', info)),
        tagline=text(one(r'<p class="pd-info__tagline">(.*?)</p>', desc)),
        features=[text(f) for f in re.findall(r'</svg>(.*?)</li>', one(r'<ul class="pd-features"[^>]*>(.*?)</ul>', t))],
        description=[text(p) for p in re.findall(r'<p>(.*?)</p>', desc)],
        mock_price_now=money(one(r'<span class="shop-card__now">(.*?)</span>\s*(?:<s|</p>)', info)),
        mock_price_was=money(one(r'<s class="shop-card__was">(.*?)</s>', info)),
        badges=badges, colours=colours, gallery=gallery, notes=notes, specs=specs,
    )

def parse_sheet():
    p = [f for f in glob.glob(os.path.join(ROOT, 'source', '*.xlsx')) if 'Product' in f][0]
    z = zipfile.ZipFile(p)
    ss = [text(s) for s in re.findall(r'<si>(.*?)</si>', z.read('xl/sharedStrings.xml').decode(), re.S)]
    rows = {}
    for col, row, attr, inner in re.findall(r'<c r="([A-Z]+)(\d+)"([^>]*?)(?:/>|>(.*?)</c>)', z.read('xl/worksheets/sheet1.xml').decode(), re.S):
        v = re.search(r'<v>(.*?)</v>', inner or '')
        if v:
            rows.setdefault(int(row), {})[col] = ss[int(v.group(1))] if 't="s"' in attr else v.group(1)
    header_row = min(r for r, c in rows.items() if any('Product Name' in str(x) for x in c.values()))
    header = rows[header_row]
    out = []
    for r in sorted(rows):
        if r <= header_row:
            continue
        rec = {header[c]: v.strip() for c, v in rows[r].items() if c in header and str(v).strip()}
        if rec.get('Product Name'):
            rec['_row'] = r
            out.append(rec)
    return [h for h in header.values()], out

def key(name):
    return re.sub(r'[^a-z0-9]', '', name.lower())

# Name differences judged to be the same product. Merged (no duplicate) but kept as drafts until the client confirms.
PROBABLE = {'Armani': 'Armani Opulenza', 'Reed Diffusers': 'Reed Diffuser'}

def shop_cards():
    t = open(os.path.join(SRC, 'shop.html'), encoding='utf8').read()
    out = {}
    for m in re.finditer(r'<article class="shop-card"([^>]*)>(.*?)</article>', t, re.S):
        data = dict(re.findall(r'data-([a-z]+)="([^"]*)"', m.group(1)))
        href = one(r'<h3 class="shop-card__title"><a href="([^"]+)"', m.group(2))
        if href:
            data['card_image'] = one(r'<img[^>]*src="([^"]+)"', m.group(2)) or ''
            out[href] = data
    return out

CARDS = shop_cards()
html_products = [dict(parse_html(f), shop=CARDS.get(os.path.basename(f), {})) for f in sorted(glob.glob(os.path.join(SRC, 'product-*.html'))) if not f.endswith('product-detail.html')]
headers, sheet = parse_sheet()
zip_products = sorted(os.listdir(IMGZIP)) if os.path.isdir(IMGZIP) else []

by_key = {key(p['name']): p for p in html_products}
matched, sheet_only = [], []
for s in sheet:
    h = by_key.get(key(s['Product Name'])) or by_key.get(key(PROBABLE.get(s['Product Name'], '\0')))
    s['_match'] = 'exact' if by_key.get(key(s['Product Name'])) else ('probable' if h else '')
    s['_html'] = h['file'] if h else ''
    (matched if h else sheet_only).append((s, h))
matched_keys = {key(h['name']) for _, h in matched}
html_only = [p for p in html_products if key(p['name']) not in matched_keys]

json.dump(dict(sheet_headers=headers, sheet=sheet, html=html_products, zip_products=zip_products),
          open(os.path.join(ROOT, 'scripts', 'import', 'data', 'products.json'), 'w', encoding='utf8'), indent=1, ensure_ascii=False)

def price(v):
    return v if v else '—'

L = ['# Product reconciliation report', '',
     'Generated by `scripts/import/reconcile.py` from the approved HTML (`product-*.html`) and the owner\'s product sheet. Re-run after the sheet changes.', '',
     'Rules applied (owner decision 2026-12-17): the sheet is the source of truth for matched products\' commercial data; empty sheet cells never overwrite HTML data; HTML-only products are imported as **drafts without prices**, because the HTML marks its prices as "MOCK PRICES … Replace before launch"; nothing is invented.', '',
     f'Sheet columns: {", ".join(headers)}', '',
     '## Summary', '',
     f'| Group | Count |', '|---|---|',
     f'| HTML products | {len(html_products)} |', f'| Sheet products | {len(sheet)} |',
     f'| Matched (sheet + HTML) | {len(matched)} |', f'| Sheet-only | {len(sheet_only)} |', f'| HTML-only (draft) | {len(html_only)} |',
     f'| Products in the image zip | {len(zip_products)} ({", ".join(zip_products)}) |', '',
     '## Matched products', '',
     '| Sheet product | HTML page | Sheet category | Sheet price (regular / sale) | HTML mock price (now / was) | Colours in HTML | Images | Notes / Specs in HTML | Status |',
     '|---|---|---|---|---|---|---|---|---|']
for s, h in matched:
    L.append(f"| {s['Product Name']}{' (probable: ' + h['name'] + ')' if s['_match'] == 'probable' else ''} | {h['file']} | {s.get('Category','—')} | {price(s.get('Regular Price (AED)', s.get('Regular Price','')))} / {price(s.get('Sale Price (AED)', s.get('Sale Price','')))} | {price(h['mock_price_now'])} / {price(h['mock_price_was'])} | {', '.join(c['name'] for c in h['colours']) or '—'} | {len(h['gallery'])} HTML{' + zip' if s['Product Name'] in zip_products else ''} | {sum(len(v) for v in h['notes'].values())} notes / {len(h['specs'])} specs | {'draft: confirm match with client' if s['_match'] == 'probable' else ('draft: no price in sheet' if not s.get('Regular Price (AED)') else 'publish (sheet price)')} |")
L += ['', '## Sheet-only products (not in the HTML)', '',
      '| Sheet row | Product | Category | Type | Coverage | Regular / sale (AED) | Images | Status |', '|---|---|---|---|---|---|---|---|']
for s, _ in sheet_only:
    imgs = 'zip' if s['Product Name'] in zip_products else ('sheet image name: ' + s['Image File Name']) if s.get('Image File Name') else 'none'
    L.append(f"| {s['_row']} | {s['Product Name']} | {s.get('Category','—')} | {s.get('Product Type','—')} | {s.get('Coverage Area', s.get('Coverage','—'))} | {price(s.get('Regular Price (AED)', s.get('Regular Price','')))} / {price(s.get('Sale Price (AED)', s.get('Sale Price','')))} | {imgs} | {'publish (sheet price + zip photos; description to be supplied)' if s.get('Regular Price (AED)') and s['Product Name'] in zip_products else 'draft: ' + ('no images' if s.get('Regular Price (AED)') else 'no price')} |")
L += ['', '## HTML-only products (imported as drafts, no price)', '',
      '| HTML page | Name | HTML category | Type line | Mock price now / was | Colours | Notes / Specs |', '|---|---|---|---|---|---|---|']
for h in html_only:
    L.append(f"| {h['file']} | {h['name']} | {h['category']} | {h['type_line']} | {price(h['mock_price_now'])} / {price(h['mock_price_was'])} | {', '.join(c['name'] for c in h['colours']) or '—'} | {sum(len(v) for v in h['notes'].values())} / {len(h['specs'])} |")
cat_changes = [(h['name'], h['category'], s['Category']) for s, h in matched if s.get('Category') and s['Category'] != h['category']]
L += ['', '## Category mapping', '',
      'HTML category "Scent Solutions" (`?category=diffusers`) and "Aromatic Oils" (`?category=oils`) map to the WooCommerce categories of the same names. Matched products take the sheet category:', '',
      '| Product | HTML category | Sheet category (used) |', '|---|---|---|']
L += [f'| {n} | {a} | {b} |' for n, a, b in cat_changes] or ['| — | — | — |']
L += ['', 'Categories with no product yet: ' + ', '.join(c for c in ['Home Fragrance', 'Car Fragrance', 'Other Aromatic Products', 'Perfumes'] if not any(x.get('Category') == c for x in sheet)) + ' (plus those whose only products are drafts).', '',
      '## Product variations', '',
      '| Product | Colours (source) | Per-colour price | Per-colour stock | Per-colour images |', '|---|---|---|---|---|']
for h in html_products:
    if h['colours']:
        L.append(f"| {h['name']} | {', '.join(c['name'] for c in h['colours'])} (HTML swatches) | not supplied: product price applies to every colour | not supplied | {'yes (HTML gallery tags each photo with its colour)' if any(g['colour'] for g in h['gallery']) else 'no'} |")
L.append('| Glimmer | none in HTML or sheet; the image zip has white (W) and black (B) photos | — | — | needs confirmation before a variation is created |')
missing = [s['Product Name'] for s in sheet if not s.get('Short Description')]
L += ['', '## Missing information', '',
      f'- Sheet columns empty for every product: ' + ', '.join(h for h in headers if h not in ('Sr No',) and not any(x.get(h) for x in sheet)) + '.',
      f'- No short description in the sheet for {len(missing)} of {len(sheet)} products; matched products keep the HTML description.',
      '- No SKUs and no stock quantities supplied: products are created without SKU and with stock status only (no quantities invented).',
      '- Sheet prices missing for: ' + ', '.join(x['Product Name'] for x in sheet if not x.get('Regular Price (AED)')) + '.',
      '', '## Missing images', '',
      '- Sheet-only products without any image: ' + ', '.join(x['Product Name'] for x, _ in sheet_only if x['Product Name'] not in zip_products) + '.',
      '- Image zip folders also contain technical data sheets (TDS); they are not used as gallery photos.',
      '', '## Needs client confirmation', '',
      '1. Probable matches: ' + ', '.join(f"{a} = {b}" for a, b in PROBABLE.items()) + ' (sheet price applied, kept as draft).',
      '2. Mistral Pro (sheet, Large Area) and Mistral (HTML, Lobby) are treated as different products.',
      '3. Category for Aromatic Candles and Reed Diffuser(s): HTML shows Scent Solutions, sheet says Home Fragrance (sheet used).',
      '4. Glimmer colour variants (zip photos show white and black).',
      '5. Prices for the 39 HTML-only products (their HTML prices are mock values) and descriptions/images for sheet-only products.',
      '6. Stock quantities and SKUs.',
      '7. "Made to Order" stock status in the sheet list: proposed mapping to WooCommerce "On backorder" with the label "Made to Order".']
open(os.path.join(ROOT, 'docs', 'PRODUCT_RECONCILIATION.md'), 'w', encoding='utf8').write('\n'.join(L) + '\n')
print(len(html_products), 'html,', len(sheet), 'sheet,', len(matched), 'matched,', len(sheet_only), 'sheet-only,', len(html_only), 'html-only')
print(headers)
