# Release readiness — 2026-12-05

Verified baseline: PR #6 merged; 11 PHPUnit tests, 43 assertions, 12 browser tests, successful build and protected preview smoke test (run 47527978518).

CRM: role-scoped inquiry queries and CSV export, follow-up filters, audit activity table, dashboard counts, merged after CI passed.

New candidate: 12 bilingual articles, 20 FAQs, six editable target-market regions, optional sanitized formatted content and a conditional floating contact action. Runtime verification pending. Rich editor does not yet support embedded images or tables. No new fleet or company facts asserted.

## Outstanding before client preview
- Additional photography for service and inner pages; only one generated hero is currently integrated.
- Human visual inspection of screenshots, polish and mobile verification beyond automated overflow checks.
- Configure actual HTTPS hosting, persistent database/media, preview credentials and backup/restore; run remote verification.
- Verify admin editing and quotation PDF in a deployed environment.

## Outstanding before full contracted production scope
- Complete advanced media library, customer CRM, notification/reminder delivery, analytics integrations, visual builder options, localized admin and remaining content inventory.
- MySQL integration tests, production secrets/configuration, mail deliverability, dependency lockfiles/security and measured performance.
- Confirm legal entity, trademark clearance, role in aviation operations, actual contact details, approved legal pages and aircraft information. Keep indexing and public launch disabled until approved.

No client preview URL has been provisioned. No real customer fixtures, fake fleet ownership, or invented operational figures.

## 2026-12-05 hero candidate
PR #7 merged after 12 PHPUnit tests / 48 assertions and 14 browser tests passed (run 47535292036). The new candidate introduces a configurable bilingual hero carousel with image uploads, internal CTAs, ordering, motion preferences and non-destructive settings seed. CI pending. No additional photographs are integrated by this change; live deployment, full media library, visual inspection and remaining administrative scope remain open.

## Central media candidate
PR #8 merged after 13 backend tests / 52 assertions and 16 browser tests passed (run 47535950389). This candidate adds a searchable image library with metadata, provenance, duplicate detection, reusable image selections in pages, sections and hero settings, and protection against deletion of referenced assets (all deletes blocked). CI pending. Advanced media processing, imports, additional photography and live hosting remain outstanding.

## Media library QA correction
Run 47561536989 passed backend, build and protected production preview, but 14 of 16 browser cases passed. Both admin cases reached the library navigation and timed out waiting for the exact heading `Media assets`. This patch explicitly defines the route and page title, checks HTTP status and navigates through the Add image action, and adds HTTP tests for administrator, content manager, viewer and sales agent access. Revalidation required before merge. No test removed or skipped.

## Site chrome and imagery candidate
PR #11 passed 23 backend tests / 75 assertions, 18 browser tests and MySQL before merge. This candidate adds a second original AI aviation image and imports two concept assets into the reusable library, default assignments to relevant service and private-jet pages, editable bilingual navigation and header/footer controls. CI pending. Two unique photos are not the original target of 40–60. Additional aircraft, cabin, cargo, facilities and editorial imagery, full CMS scope, actual client approval and remote deployment remain outstanding.
