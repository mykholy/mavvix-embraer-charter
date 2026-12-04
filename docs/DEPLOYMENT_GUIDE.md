# Deployment (unverified)

Local prerequisites: PHP 8.2+ with SQLite and required Laravel extensions, Composer, Node 22, npm. Run bash scripts/setup-local.sh. Start both services using the printed commands. Create an admin using the interactive artisan command. No default password is supplied.

Production: configure MySQL, APP_KEY, APP_DEBUG=false, storage, HTTPS, private Laravel API access, environment secrets and SMTP. Build Next.js after resolving dependencies. Set PUBLIC_LAUNCH=false and unique PREVIEW_USER/PREVIEW_PASSWORD (at least 16 characters) before starting Next.js. Restrict API exposure at the network layer; serve admin over HTTPS with appropriate access controls. Keep indexing off. Verify backup/restore and all flows before launch. No infrastructure has been provisioned.
