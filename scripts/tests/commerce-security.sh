#!/usr/bin/env bash
# Deterministic commerce and security checks against the local site (http://atmocare.local).
# Creates its own fixtures (hidden stock-managed product, test coupons), runs the checks over HTTP the way a browser
# or an attacker would, then deletes every fixture and test order. Usage: bash scripts/tests/commerce-security.sh
set -u
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
SITE="${SITE:-http://atmocare.local}"
API="$SITE/wp-json/wc/store/v1"
WP() { bash "$ROOT/scripts/wp.sh" "$@" 2>/dev/null | tail -1; }
FIX="$(cygpath -m "$ROOT/scripts/tests/commerce-fixtures.php")"
TMP="$(mktemp -d)"; JAR="$TMP/jar"; pass=0; fail=0
ok()   { pass=$((pass+1)); echo "PASS  $1"; }
bad()  { fail=$((fail+1)); echo "FAIL  $1  ($2)"; }
check() { if [ "$2" = "$3" ]; then ok "$1"; else bad "$1" "expected $3, got $2"; fi; }
js() { python -I -c "import json,sys; d=json.load(sys.stdin); print(eval(sys.argv[1]))" "$1"; }
# Store API call with the cookie session and nonce: api METHOD PATH [JSON] -> body in $TMP/b, status echoed
api() {
  local s; s=$(curl -s -o "$TMP/b" -D "$TMP/h" -w '%{http_code}' -b "$JAR" -c "$JAR" -X "$1" -H "Content-Type: application/json" -H "Nonce: $NONCE" ${3:+--data "$3"} "$API$2")
  local n; n=$(grep -i '^nonce:' "$TMP/h" | tr -d '\r' | cut -d' ' -f2); [ -n "$n" ] && NONCE="$n"; echo "$s"
}
trap 'echo "teardown: $(WP eval-file "$FIX" teardown)"; rm -rf "$TMP"' EXIT

F=$(WP eval-file "$FIX" setup); P=$(echo "$F" | js "d['product']"); echo "fixtures: $F"
curl -s -D "$TMP/h" -o /dev/null -c "$JAR" "$API/cart"; NONCE=$(grep -i '^nonce:' "$TMP/h" | tr -d '\r' | cut -d' ' -f2)

# Price tampering: client-sent prices are ignored, the server price (AED 50) is used.
s=$(api POST /cart/add-item "{\"id\":$P,\"quantity\":2,\"price\":\"0.01\",\"prices\":{\"price\":\"1\"},\"totals\":{\"line_total\":\"1\"}}")
check "add-item with forged price returns 201" "$s" 201
check "cart total uses server price (2 x 50.00)" "$(js "d['totals']['total_items']" < "$TMP/b")" 10000
check "negative quantity rejected" "$(api POST /cart/add-item "{\"id\":$P,\"quantity\":-3}")" 400
check "quantity above stock (10 > 5) rejected" "$(api POST /cart/add-item "{\"id\":$P,\"quantity\":10}")" 400
s=$(curl -s -o /dev/null -w '%{http_code}' -b "$JAR" -X POST -H "Content-Type: application/json" --data "{\"id\":$P,\"quantity\":1}" "$API/cart/add-item")
check "cart write without nonce rejected" "$s" 401

# Coupons are validated on the server.
check "unknown coupon rejected" "$(api POST /cart/apply-coupon '{"code":"no-such-code"}')" 400
check "expired coupon rejected" "$(api POST /cart/apply-coupon '{"code":"qa-expired"}')" 400
check "coupon below minimum spend rejected" "$(api POST /cart/apply-coupon '{"code":"qa-min-1000"}')" 400
check "valid coupon accepted" "$(api POST /cart/apply-coupon '{"code":"qa-valid-10"}')" 200
check "coupon discount computed by server (10%)" "$(js "d['totals']['total_discount']" < "$TMP/b")" 1000

ADDR='{"first_name":"QA","last_name":"Security","address_1":"Office 1","city":"Dubai","state":"DU","postcode":"","country":"AE","email":"qa-security@example.test","phone":"0500000009"}'
check "disabled gateway (bacs) refused at checkout" "$(api POST /checkout "{\"billing_address\":$ADDR,\"shipping_address\":$ADDR,\"payment_method\":\"bacs\"}")" 400
s=$(api POST /checkout "{\"billing_address\":$ADDR,\"shipping_address\":$ADDR,\"payment_method\":\"cod\",\"total\":\"1\",\"order_total\":\"1\"}")
check "COD checkout succeeds" "$s" 200
OID=$(js "d['order_id']" < "$TMP/b"); KEY=$(js "d['order_key']" < "$TMP/b")
O=$(WP eval-file "$FIX" order "$OID")
check "order total is server-calculated (100 - 10%)" "$(echo "$O" | js "d['total']")" 90.00
check "order paid by COD, processing" "$(echo "$O" | js "d['method']+'/'+d['status']")" cod/processing
check "stock reduced 5 -> 3" "$(WP eval-file "$FIX" stock "$P" | js "d['stock']")" 3

# Order access: wrong key, no session, not logged in, Store API without the billing email.
curl -s "$SITE/checkout/order-received/$OID/?key=wc_order_wrongkey" -o "$TMP/p1"
check "order-received with wrong key hides the order" "$(grep -c 'qa-security@example.test' "$TMP/p1")" 0
curl -s "$SITE/checkout/order-received/$OID/?key=$KEY" -o "$TMP/p2"
check "order-received with key in another session works within WooCommerce's 10-minute grace period" "$(grep -c 'qa-security@example.test' "$TMP/p2")" 1
WP eval-file "$FIX" age "$OID" >/dev/null
curl -s "$SITE/checkout/order-received/$OID/?key=$KEY" -o "$TMP/p2"
check "after the grace period another session must verify the email" "$(grep -c 'qa-security@example.test' "$TMP/p2")" 0
curl -s "$SITE/my-account/view-order/$OID/" -o "$TMP/p3"
check "view-order while logged out shows no order data" "$(grep -c 'qa-security@example.test' "$TMP/p3")" 0
s=$(curl -s -o /dev/null -w '%{http_code}' "$API/order/$OID?key=$KEY&billing_email=someone@example.test")
[ "$s" != 200 ] && ok "Store API order with wrong billing email refused ($s)" || bad "Store API order with wrong billing email refused" "got $s"
s=$(curl -s -o /dev/null -w '%{http_code}' "$SITE/wp-json/wc/v3/orders/$OID")
check "REST v3 order endpoint needs authentication" "$s" 401

# Shortcode checkout without its nonce is refused.
r=$(curl -s -b "$JAR" -X POST "$SITE/?wc-ajax=checkout" --data "billing_first_name=QA&billing_email=qa-security@example.test&payment_method=cod")
check "classic checkout without nonce refused" "$(echo "$r" | js "d.get('result')")" failure

# Cancelling restores stock.
WP eval-file "$FIX" cancel "$OID" >/dev/null
check "stock restored on cancel 3 -> 5" "$(WP eval-file "$FIX" stock "$P" | js "d['stock']")" 5

echo "----"; echo "passed=$pass failed=$fail"; [ "$fail" -eq 0 ]
