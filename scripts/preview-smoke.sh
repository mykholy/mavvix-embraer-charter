#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/../apps/web"
export PUBLIC_LAUNCH=false
export PREVIEW_USER=ci-preview
export PREVIEW_PASSWORD="$(openssl rand -hex 24)"
export PUBLIC_SITE_URL=http://127.0.0.1:3001
npm run start -- --hostname 127.0.0.1 --port 3001 >/tmp/charter-preview.log 2>&1 &
pid=$!
trap 'kill "$pid" 2>/dev/null || true' EXIT
for i in $(seq 1 40); do
  status=$(curl -s -o /dev/null -w '%{http_code}' http://127.0.0.1:3001/en || true)
  if [ "$status" = 401 ]; then break; fi
  sleep 1
done
test "$status" = 401
curl -fsS -u "$PREVIEW_USER:$PREVIEW_PASSWORD" -D /tmp/charter-preview-headers -o /tmp/charter-preview.html http://127.0.0.1:3001/en
grep -qi 'x-robots-tag:.*noindex' /tmp/charter-preview-headers
grep -qi 'Worldwide aircraft charter' /tmp/charter-preview.html
test "$(curl -s -o /dev/null -w '%{http_code}' -X POST http://127.0.0.1:3001/api/inquiries)" = 401
echo 'Production preview: authentication, protected form endpoint, authorized rendering and noindex passed.'
