#!/usr/bin/env bash
# Prints Yoast SEO and readability scores plus non-green checks for one edit screen. Needs a logged-in playwright session.
# Usage: bash scripts/tests/yoast-score.sh <post-id | term:<taxonomy>:<id>>
id="$1"; base="${BASE:-http://atmocare.local}"
case "$id" in term:*) IFS=: read -r _ tax tid <<<"$id"; url="$base/wp-admin/term.php?taxonomy=$tax&tag_ID=$tid";; *) url="$base/wp-admin/post.php?post=$id&action=edit";; esac
playwright-cli goto "$url" >/dev/null 2>&1; sleep 9
playwright-cli eval "() => { const s = window.wp?.data?.select('yoast-seo/editor'); const seo = document.querySelector('#yoast_wpseo_linkdex, #hidden_wpseo_linkdex')?.value; const rd = document.querySelector('#yoast_wpseo_content_score, #hidden_wpseo_content_score')?.value; const r = s?.getResultsForFocusKeyword?.(); const bad = (r?.results || []).filter(x => x.text && !/Good job|Well done|Great work|very good|Nice!|well done/.test(x.text)).map(x => x.text.replace(/<[^>]+>/g,'').split(':')[0]); return 'seo=' + seo + ' read=' + rd + ' | ' + bad.join(', '); }" 2>&1 | grep '^"' | tr -d '"'
