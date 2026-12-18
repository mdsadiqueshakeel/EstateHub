# EstateHub • WordPress interview project

EstateHub helps a visitor explore a small collection of homes, compare price and room counts, and read about a specific listing. Phase 2 connects the theme to a dashboard-managed catalog, AJAX filtering and two forms. All six properties, prices, testimonials and contact details are examples.

## Start the installed site

From D:\PROJECTS\WordPress in PowerShell run

```powershell
Set-Location .\EstateHub
.\start-local.ps1
```

Open [Home](http://127.0.0.1:8091/), [Properties](http://127.0.0.1:8091/properties/), [Solana Villa](http://127.0.0.1:8091/properties/solana-villa/), [About](http://127.0.0.1:8091/about/), [Contact](http://127.0.0.1:8091/contact/) or [Dashboard](http://127.0.0.1:8091/wp-admin/). The local administrator login is in `%LOCALAPPDATA%\EstateHub\login.txt`. Keep this file private and outside Git. Never rerun installation or seeding on this site.

The launcher uses the portable tools in `%LOCALAPPDATA%\SiteForge`. It checks the loopback ports before starting MySQL and PHP, then checks the home response. Windows Smart App Control blocked an Apache dependency (pcre2-8.dll). The launcher uses PHP's local development server with OPcache and router.php for pretty URLs. Leave Windows protections enabled. PHP serves only EstateHub on loopback. This server is intended for local development. MySQL is shared with other projects. Leave it running when stopping this site.

To stop only this PHP server, check the process before stopping it.

```powershell
$server = Get-CimInstance Win32_Process -Filter "Name='php.exe'" |
    Where-Object { $_.CommandLine -like '*127.0.0.1:8091 router.php*' }
$server | Select-Object ProcessId, CommandLine
# After checking the output
$server | ForEach-Object { Stop-Process -Id $_.ProcessId }
```

See `%LOCALAPPDATA%\EstateHub\server.log` for HTTP requests and `%LOCALAPPDATA%\SiteForge\runtime.log` for PHP errors if present. Check the listener if the port is busy. The launcher assumes the existing MySQL configuration and the paths in start-local.ps1.

## Phase 2 features and plugin guides

The homepage keeps the architectural hero, manual carousel, location and category sections, business introduction, labeled sample testimonials and contact link. The collection, cards, detail pages, featured selection, groups and searches read WordPress records. The hero slides and marketing sections remain theme content. Mobile navigation supports Escape. CSS honors reduced motion.

| Active plugin | Purpose |
| --- | --- |
| [Custom Post Type UI 1.19.3](docs/plugins/custom-post-type-ui.md) | Registers property, property_type and property_location with dashboard controls. |
| [Advanced Custom Fields Free 6.8.13.1](docs/plugins/advanced-custom-fields.md) | Adds nine editable fields and retrieves formatted values. |
| [EstateHub Property Filter 1.0](docs/plugins/estatehub-property-filter.md) | Combines text, taxonomy and numeric criteria without reloading results. |
| [Contact Form 7 6.2.6](docs/plugins/contact-form-7.md) | Validates contact details and includes the current listing in inquiry mail. |

### Manage a property

Open [Properties in admin](http://127.0.0.1:8091/wp-admin/edit.php?post_type=property). Choose Add New, enter a title and description, assign a type and city, select a featured image and complete Property details. Use whole numbers without currency signs or commas. The address displays on the card. The location term controls filtering independently. Featured property makes the listing eligible for the first three flagged slots by ascending ID. Unflag the previous home to replace it. Publish, edit with Update or remove with Trash. All six samples are for sale. Furnishing is unspecified and amenities are derived from the descriptions.

Try Villa and Miami together or search for Hudson. The hero submits once to the search page. The archive, taxonomy and search pages have live controls for keywords, location, type, price bounds, minimum bedrooms and status. Keywords use core title, excerpt and body search. Reset shows the entire public catalog. Changes do not rewrite the URL. This small demo returns all matches and requires JavaScript for live refinement.

### Local mail

The contact page and individual listings use different forms. The Windows launcher directs PHP mail to 127.0.0.1:18025. No receiver stays running. Before a demo, start a local SMTP catcher such as Mailpit bound to this address with forwarding off. Use fictional input and inspect the captured message. Without a listener expect a delivery error. The recipient is admin@estatehub.test. External delivery is unverified. See the [form guide](docs/plugins/contact-form-7.md).

## Stack and architecture

| Component | Role in this installation |
| --- | --- |
| WordPress 7.2 | Routes requests, manages pages, authentication, templates, metadata and search. |
| PHP 8.4.22 | Runs WordPress, the setup script and the classic theme on the server. |
| MySQL 8.4.13 | Stores page content, relationships, settings and users. |
| HTML5 | Provides semantic navigation, main content, search, buttons and landmarks. |
| CSS3 | Uses grid, flexbox, gradients, responsive type and motion preferences. |
| JavaScript and WordPress jQuery | Handle menu state, slides and AJAX filtering. |

WordPress core lives in wp-admin, wp-includes and the root PHP files. Keep core separate from customizations. WordPress loads wp-config.php, connects to MySQL, initializes plugins and the active theme, parses the URL, runs its main query and selects a template. The theme renders HTML. The browser then requests its styles, scripts and images.

### Project map and template hierarchy

- [start-local.ps1](start-local.ps1) starts the runtime. [router.php](router.php) serves existing files and routes pretty URLs to index.php.
- [setup.php](setup.php) creates the sample. [setup-schema.php](setup-schema.php), [setup-properties.php](setup-properties.php) and [setup-forms.php](setup-forms.php) reproduce Phase 2.
- [wp-content/themes/estatehub](wp-content/themes/estatehub/) contains style.css, functions.php, header.php, footer.php, assets, templates and reusable template-parts.
- [wp-content/plugins/estatehub-property-filter](wp-content/plugins/estatehub-property-filter/) contains the custom plugin. Core and third-party plugins are installed separately.
- [docs/plugins](docs/plugins/README.md) explains configuration, hooks, internals and interview questions.

WordPress selects front-page.php for Home and page.php for About and Contact. The archive uses archive-property.php. Term URLs use taxonomy.php, which reuses the archive layout. Individual listings use single-property.php. searchform.php submits the hero keyword to search.php. index.php provides the fallback. The original Properties page is a draft because the archive now owns /properties/.

get_header() and get_footer() load shared markup. wp_head(), wp_body_open() and wp_footer() provide plugin insertion points. after_setup_theme enables thumbnails, title management and primary navigation. wp_enqueue_scripts handles asset dependencies. The last argument here requests footer loading.

```php
wp_enqueue_script( 'estatehub', get_theme_file_uri( 'assets/site.js' ), [ 'jquery' ], '1.0', true );
```

## Property lifecycle and database

The existing database is estatehub_db on 127.0.0.1:3307. DB_USER is estatehub. The inspected table prefix is wp_. Passwords and salts stay in ignored wp-config.php. No custom property tables are needed.

| Table | What it stores |
| --- | --- |
| wp_posts | Titles, descriptions, statuses, slugs, attachments, ACF definitions, pages and form templates. |
| wp_postmeta | Prices, ACF reference keys, other property facts, thumbnail IDs and CF7 settings. |
| wp_terms | Names and slugs such as Miami and Villa. |
| wp_term_taxonomy | Term taxonomy, parent and usage count. |
| wp_term_relationships | Pairs of property ID and term taxonomy ID. |
| wp_options | CPT UI definitions, selected form IDs, permalinks, active plugins and theme. |
| wp_users | User accounts. wp_usermeta supplies roles and capabilities. |

1. An administrator publishes a property. CPT UI registers the type and taxonomies on init. WordPress saves the post and terms. ACF validates and stores values and reference keys. The featured image picker sets _thumbnail_id.
2. The homepage runs a secondary WP_Query in template-parts/listings.php with a featured metadata condition. get_terms() drives type and city links. Location covers use a listing in that city. The Loop uses the_post(), get_template_part() and wp_reset_postdata().
3. estate_value() retrieves values with get_field(). template-parts/card.php and facts.php format price, address, beds, baths and area. single-property.php also displays terms, amenities, furnishing and an inquiry. esc_html(), esc_url() and esc_attr() protect the matching output contexts.
4. pre_get_posts limits main public keyword searches to property. The filter shortcode initializes a server-rendered grid. filter.js sends changes to admin-ajax.php. The public or signed-in callback checks the nonce, validates values and builds WP_Query with tax_query and meta_query.
5. eh_cards() renders the same card partial into a buffer. wp_send_json_success() returns HTML and count. jQuery replaces the grid and updates live feedback. Visitor searches never change property rows.

### Inspect a record

The migration converted six child pages in place, keeping IDs 8–13, descriptions, slugs and links. It imported photos into Media Library attachments and normalized prices. Old kind, location and photo metadata remain for reference. Use current terms, fields and thumbnails for editing.

```sql
SELECT p.ID, p.post_title, m.meta_key, m.meta_value
FROM wp_posts AS p JOIN wp_postmeta AS m ON p.ID = m.post_id
WHERE p.post_type = 'property' AND p.ID = 8
  AND m.meta_key IN ('price','_price','beds','_thumbnail_id');
```

Solana Villa has price 4850000, reference field_eh_price, five bedrooms and attachment 29. IDs can differ on a fresh install. Retrieve the current price with get_field('price'). The migration creates each ACF reference on first write using the field key.

```php
foreach ( $values as $key=>$value ) update_field('field_eh_'.$key,$value,$id);
```

## Rebuilding from Git on a clean machine

Git tracks custom code, documentation and theme assets. Core, default themes, uploads, credentials and database contents are local. Back up a live site's files and database separately. These steps recreate the sample only.

1. Run `git clone https://github.com/mdsadiqueshakeel/EstateHub.git` in a new location and enter the cloned directory. Install PHP 8.4 with GD, mysqli and OPcache, MySQL and WP-CLI. Use `wp core download --version=7.2 --skip-content` in the checkout or copy the complete WordPress package excluding only wp-content/plugins. Keep wp-includes/js/tinymce/plugins. Preserve the tracked theme and plugin. Adjust runtime paths in the launcher for a different machine.
2. Start MySQL. Check for a database or user with the proposed name first. Stop if either is already in use. In a privileged MySQL session on a fresh instance, replace the placeholder with a generated private password. The escaped underscore in GRANT matches a literal underscore.

```sql
CREATE DATABASE estatehub_db CHARACTER SET utf8mb4;
CREATE USER 'estatehub'@'127.0.0.1' IDENTIFIED BY '<private-password>';
GRANT ALL ON `estatehub\_db`.* TO 'estatehub'@'127.0.0.1';
```

3. In the fresh site root, use WP-CLI's prompts for secrets. Use a unique administrator login and your own email. The example assumes the portable runtime.

```powershell
$runtime = Join-Path $env:LOCALAPPDATA 'SiteForge'
function Invoke-EstateWp { & "$runtime\php84\php.exe" "$runtime\wp-cli.phar" @args }
Invoke-EstateWp config create --dbname=estatehub_db --dbhost=127.0.0.1:3307 --dbuser=estatehub --prompt=dbpass
Invoke-EstateWp core install --url=http://127.0.0.1:8091 --title=EstateHub --admin_user=estate_admin --admin_email=admin@estatehub.test --prompt=admin_password --skip-email
Invoke-EstateWp eval-file setup.php
Invoke-EstateWp theme activate estatehub
Invoke-EstateWp plugin install custom-post-type-ui --version=1.19.3 --activate
Invoke-EstateWp plugin install advanced-custom-fields --version=6.8.13.1 --activate
Invoke-EstateWp plugin install contact-form-7 --version=6.2.6 --activate
Invoke-EstateWp eval-file setup-schema.php
Invoke-EstateWp eval-file setup-properties.php
Invoke-EstateWp eval-file setup-forms.php
Invoke-EstateWp plugin activate estatehub-property-filter
Invoke-EstateWp plugin list --skip-update-check
.\start-local.ps1
```

4. Draft the default sample page and Hello World post in the dashboard if desired. The seed uses wp_insert_post() with meta_input, sets the static front page with update_option() and refreshes permalink rules once. It aborts on duplicate slugs. Run it only on a fresh database.

5. Run each command separately. A new process loads the registered type before migration. Use your new administrator credentials. On another stack set the document root to EstateHub and enable WordPress permalinks. For an exact copy of later edits transfer the private database backup and uploads separately. Update site URLs if needed. Git restores the source and sample only. Keep the setup scripts and plugin guides updated with future changes.

## Acceptance checks

- Four active plugins. Six published properties, nine fields each, six thumbnails and three featured homes. All original listing URLs passed.
- Admin created a temporary listing. Its price changed from 888888 to 899999 in the database and frontend. Signed-in rental filtering found it. The test listing was moved to Trash.
- Villa, Miami, minimum 3980000, maximum 2395000, five beds minimum, For sale and Hudson returned 2, 2, 3, 2, 2, 6 and 1 respectively. Combined criteria found Bayview Residence. Empty results, reset to six, reversed range HTTP 400 and bad nonce HTTP 403 passed.
- Both forms rejected four blank fields. A local SMTP receiver captured both messages including the Solana Villa reference. No external inbox test.
- Chrome tested Home, Properties, Contact and a property at 320, 390, 768 and 1440 pixels. All returned HTTP 200 without horizontal overflow. PHP lint passed and final browser checks recorded no uncaught JavaScript errors. Clean-machine restoration was not tested.

## Interview practice

**Action or filter?** An action runs code at a hook. A filter returns an adjusted value.

**Why reset post data?** Secondary loops change the current post. Restoring it keeps later template tags accurate.

**Why terms and metadata together?** Location and type are shared labels. Price and area are numeric attributes of a property.

**Why separate the theme and plugin?** The plugin validates criteria and builds queries. The theme owns card presentation. Sharing one template keeps the results consistent.

**How is public search protected?** A nonce, input validation and a query limited to public published properties. A nonce alone cannot authorize private actions.

**How do you diagnose mail failures?** Check CF7 validation, then transport acceptance and finally the receiving mailbox.

## Photos

The local JPEGs are illustrative [Unsplash](https://unsplash.com/license) images. Each filename preserves its source ID. For example, [the hero photograph](https://images.unsplash.com/photo-1600585154340-be6161a56a0c) is stored as 1600585154340-be6161a56a0c.jpg. Use the same URL pattern for the other files. They do not represent actual properties for sale.

