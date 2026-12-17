#!/usr/bin/env bash
# Run WP-CLI against the Local site using Local's own PHP and WP-CLI (nothing installed globally).
# The site must be started in Local (MySQL on the port Local assigned). Usage: bash scripts/wp.sh <wp args>
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PHP="$APPDATA/Local/lightning-services/php-8.2.29+0/bin/win64/php.exe"
WPCLI="$LOCALAPPDATA/Programs/Local/resources/extraResources/bin/wp-cli/wp-cli.phar"
MYSQL_BIN="$APPDATA/Local/lightning-services/mysql-8.4.0/bin/win64/bin"
export PATH="$MYSQL_BIN:$PATH"
export MSYS_NO_PATHCONV=1   # pass args like /%postname%/ untouched; pass Windows or relative paths for files
exec "$PHP" -c "$APPDATA/Local/run/99ed-0ddx/conf/php/php.ini" -d memory_limit=1024M -d display_startup_errors=0 -d error_reporting=24575 "$WPCLI" --path="$(cygpath -m "$ROOT/app/public")" "$@"
