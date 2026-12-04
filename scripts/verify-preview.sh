#!/usr/bin/env bash
set -euo pipefail
if [[ $# -ne 2 || "$1" != https://* || "$2" != https://* ]]; then
  echo "Usage: $0 https://preview.example.com https://backend.example.com" >&2
  exit 2
fi
web="${1%/}"
api="${2%/}"
: "${PREVIEW_USER:?Set PREVIEW_USER in the environment}"
: "${PREVIEW_PASSWORD:?Set PREVIEW_PASSWORD in the environment}"
tmp="$(mktemp -d)"
trap 'rm -rf "$tmp"' EXIT
test "$(curl --max-time 20 -sS -o /dev/null -w '%{http_code}' "$web/en")" = 401
for locale in en ar; do
  curl --max-time 30 -fsS -u "$PREVIEW_USER:$PREVIEW_PASSWORD" -D "$tmp/headers" -o "$tmp/page" "$web/$locale"
  grep -qi 'x-robots-tag:.*noindex' "$tmp/headers"
  grep -qi "lang=\"$locale\"" "$tmp/page"
done
test "$(curl --max-time 20 -sS -o /dev/null -w '%{http_code}' "$api/api/v1/site")" = 403
curl --max-time 20 -fsS "$api/up" >/dev/null
echo 'Remote preview authentication, both locales, noindex, backend health and internal API protection passed.'
