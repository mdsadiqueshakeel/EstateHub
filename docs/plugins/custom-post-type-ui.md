# Custom Post Type UI

## Why and where

CPT UI gives a listing its own WordPress content type, editor menu and archive. The administrator manages content in Properties, Property Types and Locations. CPT UI's own settings screens control how those objects are registered.

## Installation and configuration

Install and activate custom-post-type-ui 1.19.3. Activate ACF too, run `wp eval-file setup-schema.php`, then run `wp eval-file setup-properties.php` in a **new process** on the Phase 1 sample. The schema script adds missing definitions to cptui_post_types and cptui_taxonomies in wp_options. The next WordPress bootstrap reads these settings and registers the types during init. The plugin calls register_post_type() and register_taxonomy(). The classic property editor supports title, body, revisions and featured image. REST exposure is off for this type. Both taxonomies are hierarchical with admin columns.

From [setup-schema.php](../../setup-schema.php)

```php
'has_archive_string'=>'properties', 'menu_icon'=>'dashicons-building',
'supports'=>['title','editor','thumbnail','revisions'], 'taxonomies'=>[],
```

The taxonomy definitions set object_types to property. Keep the keys property, property_type and property_location stable. If rewrite settings change, save Settings → Permalinks once.

## Storage and flow

Publishing creates a wp_posts row with post_type property. WordPress records term names and slugs in wp_terms, associates each with its taxonomy in wp_term_taxonomy and maps object IDs to term_taxonomy_id in wp_term_relationships. A post can have multiple terms. The administrator may trash a listing without removing a shared term.

During migration, [setup-properties.php](../../setup-properties.php) assigns terms with wp_set_object_terms(), changes each existing row with wp_update_post(), recalculates counts and flushes rewrite rules. The original collection page becomes a draft.

```php
$saved = wp_update_post(['ID'=>$id,'post_parent'=>0,'post_type'=>'property'],true);
```

A visitor clicks a link built by get_term_link() in front-page.php. WordPress resolves the slug, selects taxonomy.php and loads the shared archive layout. The filter passes the term ID to WP_Query through tax_query. Single URLs such as /properties/solana-villa/ resolve through single-property.php. No visitor browsing action writes a listing.

## Interview questions

**Why use a taxonomy for cities?** Cities are reusable labels. A term archive and an indexed relationship make them easy to browse.

**What happens on deactivation?** The stored posts and relationships remain, but the type and taxonomy routes need registration again. Reactivate CPT UI before using the catalog.

**Why retain the old IDs?** Existing links, content references, metadata and revision history stay attached to the same objects.
