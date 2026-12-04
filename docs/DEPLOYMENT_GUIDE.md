# Deployment (unverified)

Local prerequisites: PHP 8.2+ with SQLite and required Laravel extensions, Composer, Node 22, npm. Run bash scripts/setup-local.sh. Start both services using the printed commands. Create an admin using the interactive artisan command. No default password is supplied.

Production: configure MySQL, APP_KEY, APP_DEBUG=false, storage, HTTPS, private Laravel API access, environment secrets and SMTP. Build Next.js after resolving dependencies. Set PUBLIC_LAUNCH=false and unique PREVIEW_USER/PREVIEW_PASSWORD (at least 16 characters) before starting Next.js. Restrict API exposure at the network layer; serve admin over HTTPS with appropriate access controls. Keep indexing off. Verify backup/restore and all flows before launch. No infrastructure has been provisioned.

Production must set the same randomly generated CHARTER_INTERNAL_API_TOKEN (at least 32 characters) on Laravel and Next.js. Keep it server-side and never prefix it NEXT_PUBLIC_. The API denies production requests without this secret. Restrict the backend at network level as well. The media directory contains public marketing images only, never customer documents.
