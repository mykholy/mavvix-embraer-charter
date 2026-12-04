#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
command -v composer >/dev/null
command -v npm >/dev/null
(
 cd apps/api
 test -f .env || cp .env.example .env
 mkdir -p bootstrap/cache storage/framework/{cache/data,sessions,views} storage/logs storage/app/{public,private}
 touch database/database.sqlite
 composer install --no-interaction
 if ! grep -q '^APP_KEY=base64:' .env; then php artisan key:generate; fi
 DB_DATABASE="$PWD/database/database.sqlite" php artisan migrate --seed --force
 if [ ! -e public/storage ]; then php artisan storage:link; fi
)
(
 cd apps/web
 test -f .env.local || cp .env.example .env.local
 npm install
)
echo 'Start API: cd apps/api && DB_DATABASE="$PWD/database/database.sqlite" php artisan serve'
echo 'Start Web: cd apps/web && npm run dev'
echo 'Create administrator: cd apps/api && DB_DATABASE="$PWD/database/database.sqlite" php artisan charter:admin your-email'
