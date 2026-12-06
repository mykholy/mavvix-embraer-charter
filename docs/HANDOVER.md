# Client handover gate
## Verified baseline
PR #12 merged after 25 PHPUnit tests, 84 assertions, 20 browser tests, MySQL and preview smoke checks passed. Evidence: https://github.com/mykholy/mavvix-embraer-charter/actions/runs/47571719894
## Release candidate
Customer directory, backfill, due follow-up queue, scheduled in-app notifications and authorized PDF rendering test. Await CI on this candidate.
## Private preview checklist
1. Approve provisional branding and illustrative visuals; replace with licensed client images when available.
2. Provision two HTTPS hosts and persistent MySQL/media; configure shared token and preview credentials outside Git.
3. Run migrations, seed empty preview database, create unique administrator via charter:admin. Never reuse CI credentials.
4. Configure scheduler every minute, mail delivery, encrypted backups and restore drill. Verify HTTPS URLs using scripts/verify-preview.sh.
5. Verify login, image upload, live content publish, inquiry delivery, assignment, due notification, authorized PDF and mobile/desktop appearance on actual hosts.
6. Provide preview URL and admin account through separate secure communication; confirm client acceptance.
## Public launch gates
Verified company details, licenses/operating role and trademark clearance; approved privacy/legal text; approved images; real contact details; security/performance and backup review; explicit launch approval. Keep PUBLIC_LAUNCH=false until approved.
## Known scope gaps
Two unique generated photos (target 40–60); not all original admin capabilities, Arabic admin localization, analytics, rich media insertion, Lighthouse audit, real mail and hosting. No public URL or verified production infrastructure available. Do not describe candidate as complete production release.

## Post-merge browser regression
Run 47598754194 had 19/20 browser passes; the desktop admin sign-in submitted an empty Livewire password state even though the DOM input showed the value. The candidate now waits for Livewire/Alpine initialization and uses actual sequential key input, then checks field values before submitting. Added customer directory browser navigation. Re-run required; no test disabled.
