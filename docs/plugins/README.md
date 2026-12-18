# Plugin inventory

WP-CLI returned an empty plugin list for EstateHub Phase 1. No active, inactive or bundled plugins are installed. The PHP theme, WordPress search and WordPress-provided jQuery cover the current behavior.

| Planned for Phase 2 | Intended use |
| --- | --- |
| Custom Post Type UI | Register the property post type for admin and public queries. |
| Advanced Custom Fields | Edit structured property facts in the dashboard. |
| Contact Form 7 | Handle inquiries on Contact Us after mail configuration. |
| Custom EstateHub filtering plugin | Add structured criteria to the property catalog. |

When adding a plugin, run `wp plugin list`, update this inventory and the project README, and create `docs/plugins/<plugin-slug>.md`. Record the version, purpose, settings, exact usage locations, request flow, hooks and important functions, database reads and writes, a real code example, verification steps and interview questions with answers. Keep private settings out of examples.
