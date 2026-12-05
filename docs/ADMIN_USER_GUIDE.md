# Administration guide (source implementation; runtime verification pending)

Create the initial admin with the secure interactive artisan command. Content entries are grouped by kind. The editor accepts separate English and Arabic text, optional image uploads, and ordered content blocks. Supported dynamic blocks include services, aircraft, industries, articles, FAQs, coverage, process and responsibility sections. Theme, width, device visibility and enabled state can be selected for content blocks. Some homepage elements remain hardcoded; the editor is not yet a complete visual website builder.

Content edits create snapshots of the previous version. Use Restore revision as draft to review a previous version without publishing it automatically. Draft edits and restored revisions leave the last published snapshot live. Select Publish changes to replace it, or Unpublish to remove the public version. Published slugs and kinds are locked in the editor while live to avoid accidental link changes.

Inquiries can be assigned, updated, and followed up according to roles. Authorized sales managers can create quotations, calculate totals server-side, and export PDFs. All workflow features remain subject to runtime testing.

## Homepage layout
The hero title, summary and image are managed by the Home content entry. Eleven seeded body sections can be reordered, disabled, duplicated and edited. The quick inquiry links, editorial, service directory, aircraft directory, coverage, process, industries, articles, responsibility, FAQs and final CTA are rendered from the published section list. Some operational labels, navigation destinations and process step text are still fixed. For existing installations, rerun HomepageSeeder only after reviewing the current layout; the seeder skips non-default layouts and drafts.

## Managed hero slider
Open Site Settings > hero to add, reorder, duplicate, disable or customize up to eight slides. Each slide has bilingual text, CTA labels, approved internal route choices, desktop/mobile image uploads and overlay intensity. The Home-derived slide uses the existing Home title, summary and image. Autoplay is off by default; if enabled it pauses on hover, keyboard focus and reduced-motion preference. When all slides are disabled, a single Home-derived fallback remains. The second seeded slide uses existing decorative SVG artwork, not a new private jet photograph. Hero settings take effect directly, not through the content revision workflow.
