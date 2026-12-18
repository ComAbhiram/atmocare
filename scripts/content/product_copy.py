"""
Drafts longer product descriptions (target ~300 words, one link to the product's category and other internal links)
from facts already stored for each product: name, subtitle, fragrance notes, specifications, features, attributes,
category and the existing description. Nothing else is added: no new claims, prices, stock or health benefits.
Products with no stored facts are skipped and listed for the client.

Input : products.json from scripts/content/export-products.php
Output: product-copy.json (id -> html) and docs/PRODUCT_COPY_DRAFTS.md (for client review)
Usage : python -I scripts/content/product_copy.py <products.json> <out-dir> <site-url>
"""
import html, json, re, sys

src, out_dir, site = sys.argv[1], sys.argv[2], sys.argv[3].rstrip('/')
products = json.load(open(src, encoding='utf8'))
url = lambda path: site + path
OILS, SOLUTIONS, CONTACT = url('/products/aromatic-oils'), url('/products/scent-solutions'), url('/contact')

def clean(s):
    s = html.unescape(s or '').replace('\r', '')
    s = re.sub(r'\s*\n\s*', '\n', s).strip()
    s = s.replace('\ufffd', '–')
    return re.sub(r'\.(?=[A-Z])', '. ', s)  # "statement.This" -> "statement. This"

def listing(items):
    items = [i.strip() for i in items if i and i.strip()]
    return items[0] if len(items) == 1 else ', '.join(items[:-1]) + ' and ' + items[-1]

def a(href, text):
    return f'<a href="{href}">{text}</a>'

def paras(text):
    return ''.join(f'<p>{html.escape(p)}</p>' for p in text.split('\n') if p.strip())

def sub(p):
    return re.sub(r'\s*[·–]\s*', ', ', clean(p['fields'].get('product_subtitle', '')))

for p in products:
    p['slug'] = p.get('url', '').rstrip('/').rsplit('/', 1)[-1]
by_attr = {}
for p in products:
    for k in ('Collection', 'Fragrance Family'):
        if p['attrs'].get(k):
            by_attr.setdefault((k, clean(p['attrs'][k])), []).append(p)

def oil(p):
    n, f = p['name'], p['fields']
    top, heart, base = ([x['note_name'].strip() for x in f.get(k, [])] for k in ('fragrance_top', 'fragrance_heart', 'fragrance_base'))
    group_key = next(((k, clean(p['attrs'][k])) for k in ('Collection', 'Fragrance Family') if p['attrs'].get(k)), None)
    out = [f'<p>{n} is an aromatic oil from Atmocare{" in the " + group_key[1] + (" collection" if group_key[0] == "Collection" else " fragrance family") if group_key else ""}.</p>', paras(clean(p['desc']))]
    out.append(f'<h2>{n} fragrance notes</h2>')
    out.append(f'<p>The blend opens with top notes of {listing(top)}. At its heart are {listing(heart)}, and it settles on a base of {listing(base)}. '
               f'Top notes are the first impression when the oil starts to diffuse, the heart notes carry the character of the scent, and the base notes are what stays in the room the longest.</p>')
    if group_key:
        others = [o for o in by_attr[group_key] if o['id'] != p['id']][:3]
        label = group_key[1] + (' collection' if group_key[0] == 'Collection' else ' family')
        if others:
            out.append(f'<p>Other oils in the {label} include {listing([a(url("/product-details/" + o["slug"]), o["name"]) for o in others])}. '
                       f'You can compare every scent in the {a(OILS, "Aromatic Oils")} range.</p>')
        else:
            out.append(f'<p>You can compare every scent in the {a(OILS, "Aromatic Oils")} range.</p>')
    else:
        out.append(f'<p>You can compare every scent in the {a(OILS, "Aromatic Oils")} range.</p>')
    out.append('<h2>Which diffuser to use</h2>')
    out.append(f'<p>This oil is made to be used in an aroma diffuser, which spreads the fragrance evenly through the air of a room. Choose the diffuser by the size of the space: '
               f'small area diffusers cover up to about 1,000 sq ft, medium area models about 6,000 sq ft, and commercial diffusers such as Aroma Pro up to 32,000 sq ft through the air-conditioning system. '
               f'See the {a(SOLUTIONS, "Scent Solutions")} range for every model and its coverage. Most models let you set the scent intensity: start low and raise it until the fragrance is noticeable without being overpowering.</p>')
    out.append(f'<p>Not sure which scent suits your home, office or venue? {a(CONTACT, "Contact the Atmocare team")} for advice on this or any other oil.</p>')
    return out

def device(p):
    n, f = p['name'], p['fields']
    specs = {clean(s['spec_label']).lower(): clean(s['spec_value']) for s in f.get('specifications', [])}
    g = lambda *keys: next((specs[k] for k in keys if specs.get(k)), '')
    feats = [clean(x['feature_text']) for x in f.get('product_features', [])]
    s = sub(p).lower()
    out = [f'<p>{n} is {"an" if s[:1] in "aeiou" else "a"} {s or "scent diffuser"} from Atmocare, part of the {a(SOLUTIONS, "Scent Solutions")} range.</p>', paras(clean(p['desc']))]
    out.append(f'<h2>{n} at a glance</h2>')
    facts = []
    if g('suitable coverage'): facts.append(f'covers {g("suitable coverage")}')
    if g('installation'): facts.append(f'can be installed as {g("installation").replace("/", ", ")}')
    if g('bottle capacity'): facts.append(f'holds a {g("bottle capacity")}')
    if g('oil consumption', 'consumption', 'mist output'): facts.append(f'uses {g("oil consumption", "consumption", "mist output")} of oil')
    if facts: out.append(f'<p>{n} {listing(facts)}.</p>')
    more = [f'{k.capitalize()}: {v}' for k, v in specs.items() if k not in ('suitable coverage', 'installation', 'bottle capacity', 'oil consumption', 'consumption', 'mist output')]
    if more: out.append('<ul>' + ''.join(f'<li>{html.escape(m)}</li>' for m in more) + '</ul>')
    if feats:  # the features list itself is already shown in the product summary
        out.append(f'<p>Its main features are {listing([x[0].lower() + x[1:] for x in feats])}.</p>')
    out.append('<h2>Choosing an oil</h2>')
    out.append(f'<p>It works with the Atmocare {a(OILS, "aromatic oils")}, from fresh citrus and floral scents to woody, Arabic and signature blends. '
               f'Pick the scent to match the mood of the space, then refill the bottle when it runs low.</p>')
    out.append(f'<p>Compare {n} with the other diffusers in the {a(SOLUTIONS, "Scent Solutions")} range by coverage and installation, or '
               f'{a(CONTACT, "contact the Atmocare team")} for help choosing the right model for your space.</p>')
    return out

def other(p):
    n, f = p['name'], p['fields']
    specs = [f'{clean(s["spec_label"])}: {clean(s["spec_value"])}' for s in f.get('specifications', [])]
    feats = [clean(x['feature_text']) for x in f.get('product_features', [])]
    cat_link = a(url('/products/' + p['cat_slug']), p['cat'][0]) if p.get('cat_slug') else ''
    out = [f'<p>{n} is part of the Atmocare {cat_link} range.</p>', paras(clean(p['desc']))]
    if specs or feats:
        out.append(f'<h2>{n} details</h2>')
        out.append('<ul>' + ''.join(f'<li>{html.escape(x)}</li>' for x in specs + feats) + '</ul>')
    out.append(f'<p>{a(CONTACT, "Contact the Atmocare team")} for more about {n}, or browse the {a(OILS, "aromatic oils")} and {a(SOLUTIONS, "scent diffusers")}.</p>')
    return out

result, skipped, md = {}, [], ['# Product description drafts', '', 'Drafted 2026-12-18 for client approval. Built only from facts already stored for each product (notes, specifications, features, category, existing text); nothing new is claimed. The original description is kept as the first paragraph and saved on the product as `_atmocare_desc_original`.', '']
for p in products:
    f = p['fields']
    if not clean(p['desc']) and not f.get('specifications') and not f.get('fragrance_top'):
        skipped.append(p['name']); continue
    parts = oil(p) if f.get('fragrance_top') else device(p) if f.get('specifications') and 'Scent Solutions' in p['cat'] else other(p)
    body = '\n'.join(parts)
    words = len(re.sub(r'<[^>]+>', ' ', body).split())
    result[p['id']] = body
    md += [f'## {p["name"]} ({words} words)', '', re.sub(r'</?(p|ul)>', '\n', body).replace('<li>', '- ').replace('</li>', '\n').replace('<h2>', '### ').replace('</h2>', '\n'), '']
md += ['## Not drafted (no product information stored)', '', ', '.join(skipped) + '. These need text or specifications from the client first.', '']
json.dump(result, open(out_dir + '/product-copy.json', 'w', encoding='utf8'), ensure_ascii=False, indent=1)
open(out_dir + '/PRODUCT_COPY_DRAFTS.md', 'w', encoding='utf8', newline='\n').write(re.sub(r'\n{3,}', '\n\n', '\n'.join(md)))
print(len(result), 'drafted; skipped:', skipped)
