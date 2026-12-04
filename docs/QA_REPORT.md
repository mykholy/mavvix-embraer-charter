# QA report — 2026-12-04

Remote source review, not runtime verification.

- PR #1 is mergeable, but three previous workflow runs concluded failure; their jobs list was empty. No specific runner or billing failure reason is established.
- Fixed expired-session redirect for the quotation PDF endpoint to the Filament sign-in route, and added a guest redirect test.
- Added explicit push triggers and direct PHPUnit invocation (no dependency on the artisan test command).
- Bilingual search now queries localized JSON keys.
- Added bilingual editorial content derived from the known business scope; no operational claims, customer records, fabricated fleet details or unconfirmed contacts.
- Local runtime has PHP and Node but no Composer and DNS cannot resolve GitHub. Dependency install and browser tests cannot be certified in this environment.
- Public launch remains disabled pending successful tests and client verification.

## Verified run 47372222475

After fixing YAML syntax and the PrivacySeeder bracket mismatch, GitHub Actions completed successfully: PHP source syntax, dependency installation, SQLite migrations and seeders, PHPUnit 6 tests / 23 assertions, Next.js production build, TypeScript verification, startup and two Playwright browser tests. PR #1 was merged as 599c6808eccdd18c87e16e713fc1e397a0280a4f. Evidence: https://github.com/mykholy/mavvix-embraer-charter/actions/runs/47372222475

The expanded browser suite validates real form submission, desktop/mobile public page overflow checks and a disposable CI administrator sign-in. Its results must be verified separately. No production launch or visual design review is asserted.

## Expanded run 47372927558
Backend, build, application startup, complete inquiry submission and admin sign-in passed. Browser suite: 6 passed, 2 failed on horizontal overflow at /ar/contact. The form honeypot was positioned 10,000px offscreen using a physical left offset, which can expand the RTL scrolling area. Replaced it with a clipped 1px element inside a positioned form; added shrink-safe grid tracks and diagnostic overflow assertions. A new run is required to confirm the fix. Previous screenshots: https://github.com/mykholy/mavvix-embraer-charter/actions/runs/47372927558/artifacts/15861286569

## Verified responsive repair
Run 47383233898 passed all 8 browser tests, 6 backend tests / 23 assertions, build and typecheck. PR #2 merged at 50a9b8bedbbc8fa410d25b17b478c90b4064dc99; run 47383751832 passed on main. New homepage editing and production preview smoke tests require their own CI result.
