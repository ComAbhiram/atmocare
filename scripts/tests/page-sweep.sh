#!/usr/bin/env bash
# QA sweep: for each page and width, prints status, horizontal overflow, h1 count, images without alt,
# unlabelled form fields and console errors. Usage: bash scripts/tests/page-sweep.sh [session-name]  (session must be open)
S="${1:-default}"
BASE="${BASE:-http://atmocare.local}"   # e.g. BASE=https://wp.intersmarthosting.in/sites/atmocare
PAGES="/ /shop/ /product-category/scent-solutions/ /product/aura/ /product/mistral/ /about/ /clients/ /contact/ /blog/ /scent-contracting/ /scent-contracting/corporate-scent-contracting/ /privacy-policy/ /cart/ /my-account/ /does-not-exist/"
CHECK="() => { const lab = el => el.labels?.length || el.getAttribute('aria-label') || el.getAttribute('aria-labelledby') || el.type==='hidden' || el.closest('[hidden]') || el.offsetParent===null; return JSON.stringify({ over: document.documentElement.scrollWidth - innerWidth, h1: document.querySelectorAll('h1').length, noAlt: [...document.images].filter(i => !i.hasAttribute('alt')).length, unlabelled: [...document.querySelectorAll('input,select,textarea')].filter(e => !lab(e)).map(e=>e.name||e.id).slice(0,3) }); }"
for w in 375 1440; do
  playwright-cli -s="$S" resize $w 900 >/dev/null 2>&1
  for p in $PAGES; do
    code=$(curl -s -o /dev/null -w '%{http_code}' "$BASE$p")
    playwright-cli -s="$S" goto "$BASE$p" >/dev/null 2>&1
    r=$(playwright-cli -s="$S" eval "$CHECK" 2>&1 | grep '^"' | tr -d '\\')
    e=$(playwright-cli -s="$S" console error 2>&1 | grep -c '^\[ERROR\]\|^- \[error\]\|\[error\]')
    echo "$w $code $p $r console_errors=$e"
  done
done
