#!/usr/bin/env bash
# Minify the theme's own CSS and JS next to the source files (style.css -> style.min.css).
# Run after changing a stylesheet or script and commit both files: staging and live load the .min copy.
# smoothscroll.js is the approved master file and is left as it is.
set -euo pipefail
cd "$(dirname "$0")/../app/public/wp-content/themes/atmocare/assets"
FILES=$(ls css/*.css js/*.js | grep -v -e '\.min\.' -e '^js/smoothscroll\.js$')
npx --yes esbuild@0.25.0 $FILES --minify --target=esnext --charset=utf8 --log-level=warning --outbase=. --outdir=. --out-extension:.css=.min.css --out-extension:.js=.min.js
