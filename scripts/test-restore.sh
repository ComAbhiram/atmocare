#!/usr/bin/env bash
# Restore test in isolation: loads a backup into a temporary database (atmocare_restore_test) on Local's MySQL,
# compares table and row counts with the live database, then drops ONLY the temporary database.
# The live database is read, never written. Usage: bash scripts/test-restore.sh [backups/<file>.sql] (default: newest)
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
CFG="$ROOT/app/public/wp-config.php"
val() { grep -oE "'$1',[[:space:]]*'[^']*'" "$CFG" | sed -E "s/.*'([^']*)'$/\1/"; }
BIN="$APPDATA/Local/lightning-services/mysql-8.4.0/bin/win64/bin"
FILE="${1:-$(ls -t "$ROOT"/backups/*.sql | head -1)}"
LIVE="$(val DB_NAME)"; TEST=atmocare_restore_test
[ "$TEST" != "$LIVE" ] || { echo "refusing: test DB equals live DB"; exit 1; }
export MYSQL_PWD="$(val DB_PASSWORD)"
my() { "$BIN/mysql.exe" --host=127.0.0.1 --port="${ATMO_DB_PORT:-10210}" --user="$(val DB_USER)" --default-character-set=utf8mb4 "$@"; }
trap 'my -e "DROP DATABASE IF EXISTS $TEST"' EXIT
my -e "DROP DATABASE IF EXISTS $TEST; CREATE DATABASE $TEST CHARACTER SET utf8mb4"
my "$TEST" < "$FILE"
counts() { for t in $(my -N -e "SELECT table_name FROM information_schema.tables WHERE table_schema='$1' ORDER BY table_name" | tr -d "\r"); do echo "$t $(my -N -e "SELECT COUNT(*) FROM \`$1\`.\`$t\`" | tr -d "\r")"; done; }
counts "$TEST" > "$ROOT/backups/.restore-test.txt"; counts "$LIVE" > "$ROOT/backups/.restore-live.txt"
echo "backup: $(basename "$FILE")"
echo "tables restored: $(wc -l < "$ROOT/backups/.restore-test.txt") (live: $(wc -l < "$ROOT/backups/.restore-live.txt"))"
echo "key rows (restored / live):"
for t in wp_posts wp_postmeta wp_options wp_terms wp_users wp_wc_orders; do
  printf '  %-14s %s / %s\n' "$t" "$(grep "^$t " "$ROOT/backups/.restore-test.txt" | cut -d' ' -f2)" "$(grep "^$t " "$ROOT/backups/.restore-live.txt" | cut -d' ' -f2)"
done
my -N -e "SELECT CONCAT('siteurl in restore: ', option_value) FROM $TEST.wp_options WHERE option_name='siteurl'"
