#!/usr/bin/env bash
# Checks that the REST API, WordPress information files and author enumeration answer 404 to visitors, while the
# routes the front end needs still work. Usage: bash scripts/tests/hardening.sh   (BASE=https://... for staging)
BASE="${BASE:-http://atmocare.local}"
pass=0; fail=0
check() { # expected-status path [body-must-contain]
  local body code
  body=$(curl -s -H 'Accept: text/html' -w '\n%{http_code}' "$BASE$2"); code=${body##*$'\n'}; body=${body%$'\n'*}
  if [ "$code" = "$1" ] && { [ -z "$3" ] || grep -q "$3" <<<"$body"; }; then pass=$((pass+1)); else fail=$((fail+1)); echo "FAIL $2: got $code, expected $1 ${3:+containing $3}"; fi
}
for p in /wp-json /wp-json/ /wp-json/wp/v2/users /wp-json/wp/v2/posts /wp-json/wc/store/v1/products "/?rest_route=/" "/?rest_route=/wp/v2/users" \
         "/?author=1" /author/admin/ /readme.html /license.txt /wp-config-sample.php /xmlrpc.php /wp-links-opml.php /wp-admin/install.php; do
  check 404 "$p" "Page not found"
done
check 200 "/wp-json/atmocare/v1/search?q=aura" '"name":"Aura"'
check 200 "/wp-json/wc/store/v1/cart" '"items"'
check 200 "/?s=oil&post_type=product" "Showing"
check 200 "/"
echo "hardening: $pass passed, $fail failed"
[ "$fail" -eq 0 ]
