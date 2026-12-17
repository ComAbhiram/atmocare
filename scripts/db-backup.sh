#!/usr/bin/env bash
# Export the Local site database to backups/ (git-ignored). Usage: bash scripts/db-backup.sh <label>
# Credentials are read from wp-config.php at run time and never written anywhere.
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
CFG="$ROOT/app/public/wp-config.php"
val() { grep -oE "'$1',[[:space:]]*'[^']*'" "$CFG" | sed -E "s/.*'([^']*)'$/\1/"; }
PORT="${ATMO_DB_PORT:-10210}"   # Local's MySQL port for this site (sites.json)
OUT="$ROOT/backups/$(date +%Y%m%d-%H%M)-${1:?label required}.sql"
mkdir -p "$ROOT/backups"
MYSQL_PWD="$(val DB_PASSWORD)" "$APPDATA/Local/lightning-services/mysql-8.4.0/bin/win64/bin/mysqldump.exe" \
  --host=127.0.0.1 --port="$PORT" --user="$(val DB_USER)" --single-transaction --routines --default-character-set=utf8mb4 \
  "$(val DB_NAME)" > "$OUT"
grep -q 'Dump completed' "$OUT" && echo "backup: $OUT ($(wc -c < "$OUT") bytes)"
