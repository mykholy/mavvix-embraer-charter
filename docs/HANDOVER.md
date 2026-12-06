# Embraer Charter — client handover gate (2026-12-06)

## Verified baseline
Main e652c6c9e2e211888afe6896882f57c85d9d8eed includes PRs 1–15. Run 47600541553: 28 backend tests, 102 assertions, 20 browser tests. MySQL: 47600541645. Lighthouse: 47600541517. These are isolated CI results, not live-server acceptance.

## Preview deployment
- Proposed hosts: embraer-charter.mavvix.com and embraer-admin.mavvix.com. DNS lookup on 2026-12-06 returned no records for either. Hosting is not verified.
- Use the separately distributed deployment/media pack. It contains 16 small WebP concept images; the two larger bundled assets are already in Git. Import requires a local pack directory, not a URL.
- Provision HTTPS hosts and persistent database/media, set unique secrets and keep public launch disabled. Create a unique admin via charter:admin. Schedule follow-up checks every minute via Laravel scheduler. Verify real email, backups and restore separately.
- Verify both locales, admin login, upload and publish, inquiry delivery, assigned follow-up, authorized PDF, and responsive appearance on the actual hosts.
- Share preview credentials separately; never include environment files, CI credentials or internal tokens in handover material.

## New import verification candidate
Validate manifest metadata, checksums, duplicates and targets before mutation. Restore missing registered files only from matching verified contents. Tests cover valid import, preservation of custom fields and edits, idempotent reimport and rejection of an invalid checksum before mutation. CI must pass. This does not claim that the external 16-image pack has been imported on a live server.

## Before public launch
Verify legal entity, trademark and operating role, applicable licensing, contact details, privacy text, licensed imagery and public launch approval. Keep both launch flags false until approved.

## Outstanding original scope
40–60 distinct high-resolution photographs (18 concepts available, 16 low-resolution crops separately distributed); complete Arabic admin localization, advanced visual builder and analytics, rich media insertion, real mail delivery, hosted backup/restore, live verification and final client acceptance. Do not claim full contractual completion.

## Self-contained seed candidate
All 16 previously distributed WebP binaries have been added to the repository with verified Git blob SHA values, in addition to the two existing hero files. Normal db:seed now invokes the importer automatically. The separately distributed ZIP is no longer required after this candidate is merged. Standard deployment still requires persistent storage, storage:link and matching frontend/backend configuration. CI must pass on the combined change before claiming runtime verification. The original 40–60 high-resolution photo target is not satisfied by the 18 available concept assets.
