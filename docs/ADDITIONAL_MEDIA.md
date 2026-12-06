# Self-contained media and default seed

All 16 additional WebP files are checked into apps/api/database/seeders/data/media/assets/ alongside their SHA-256 manifest. The two larger hero assets already live in apps/web/public/brand/. From the full monorepo checkout, run migrations and then php artisan db:seed --force in apps/api. DatabaseSeeder invokes both image seeders automatically, validates the files and registers all 18 assets in the media library. No external ZIP, download, or import environment variable is required.

Default assignments cover all 12 articles, 8 industries and 6 services on a fresh seed. Each asset is an AI-generated illustrative concept. No actual company aircraft or facilities are represented. The 16 crops are approximately 414 x 231 pixels; use them primarily as card imagery. The IL-76 and Hercules entries retain generic artwork instead of misidentified photographs.

Re-running db:seed does not overwrite existing custom images or titles; it restores missing registered asset files from matching bundled bytes. Existing import markers are retained. Optional external packs can still be imported explicitly with CHARTER_MEDIA_IMPORT_DIR and --class=AdditionalVisualSeeder. Do not set that override for standard deployments.

Use persistent apps/api/storage across releases and run php artisan storage:link during deployment. Do not use migrate:fresh on a populated database. Default seeding does not create users, inquiries, fake company contacts, credentials or legal approvals. Create the administrator securely with charter:admin after first deployment.
