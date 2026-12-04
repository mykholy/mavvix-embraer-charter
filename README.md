# Embraer Charter | Mavvix Software

Independent bilingual aviation inquiry platform. **Initial implementation; not production ready.** See [status](docs/STATUS.md) and [verification register](docs/CONTENT_VERIFICATION.md).

## Run locally

Requires PHP 8.2+, Composer, SQLite extension, Node 22 and npm.

```bash
bash scripts/setup-local.sh
```

Follow the printed commands to run the API on port 8000 and Next.js on port 3000; create an administrator through the interactive command. Visit /en, /ar and the API host /admin.

## Tests

```bash
cd apps/api && php artisan test
```

```bash
cd apps/web && npm run typecheck && npm run build
npx playwright install chromium
npm test
```

Playwright requires both running services and seeded content. Tests have not been executed in the authoring environment. No default production credentials or fabricated customer records. Keep production preview private until the verification register is resolved.
