# EstateHub • WordPress interview project

EstateHub helps a visitor explore a small collection of homes, compare price and room counts, and read about a specific listing. Phase 1 demonstrates how a classic PHP theme can turn WordPress content into an accessible, responsive catalog. All six properties, prices, testimonials and contact details are examples.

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

## What works

- The homepage includes navigation, three manually controlled hero photos, keyword search, the first three listings in ID order, property types, locations, an introduction, labeled sample testimonials, a contact link and footer.
- The collection shows all six listings. Each card opens its own page with photo, price, bedrooms, bathrooms, floor area, location and description.
- Try Miami, Tribeca or Solana Villa. The form sends a GET request using the WordPress parameter `s`. The type and city links run the same text search. WordPress matches words in titles, excerpts and body copy. Changing just a metadata value will not change those matches. Unrelated mentions in descriptions can also match.
- Contact explains the demo status. Its example address cannot receive mail. There is no submission endpoint, saved inquiry, advanced filtering, booking system or external service.
- Mobile menu, Escape dismissal, keyboard controls and reduced-motion styles are included. The desktop grid changes to two columns on tablets and one on small phones.
- MediBook is outside the scope of this project.

## Stack and architecture

| Component | Role in this installation |
| --- | --- |
| WordPress 7.2 | Routes requests, manages pages, authentication, templates, metadata and search. |
| PHP 8.4.22 | Runs WordPress, the setup script and the classic theme on the server. |
| MySQL 8.4.13 | Stores page content, relationships, settings and users. |
| HTML5 | Provides semantic navigation, main content, search, buttons and landmarks. |
| CSS3 | Uses grid, flexbox, gradients, responsive type and motion preferences. |
| JavaScript and WordPress jQuery | Handle menu state and manual slide changes after the DOM is ready. |

WordPress core lives in wp-admin, wp-includes and the root PHP files. Keep core separate from customizations. WordPress loads wp-config.php, connects to MySQL, initializes plugins and the active theme, parses the URL, runs its main query and selects a template. The theme renders HTML. The browser then requests its styles, scripts and images.

### Project map

```text
EstateHub/
  .gitignore                Local runtime and secret exclusions
  README.md
  docs/plugins/README.md    Plugin inventory
  start-local.ps1           Windows launcher
  router.php                Local front controller
  setup.php                 One-time WP-CLI seed
  wp-config.php             Private local configuration
  wp-admin/ wp-includes/    WordPress core
  wp-content/
    plugins/                Empty
    themes/estatehub/
      style.css             Theme header, layout and responsive rules
      functions.php         Hooks, query scope, image map and icons
      header.php footer.php Shared layout
      front-page.php        Homepage
      page-properties.php   Full collection
      page.php              About and contact
      property.php          Single property
      index.php             Search, empty state and fallback
      searchform.php        Shared keyword search
      assets/               Local photographs and site.js
      template-parts/       brand.php, listings.php, card.php, facts.php
```

### Template hierarchy and hooks

1. The static Home page uses front-page.php. The Properties slug selects page-properties.php before page.php. Keep the slugs properties, about and contact stable because the links and template checks depend on them.
2. WordPress normally tries page-specific templates followed by page.php and index.php. A page_template filter checks the parent ID and chooses property.php for direct children of Properties. The filename property.php has no special meaning by itself.
3. There is no search.php or 404.php, so index.php handles both through conditional tags. Search uses the main loop. Home and Properties use a secondary WP_Query in template-parts/listings.php.
4. get_header() and get_footer() load the common layout. wp_head(), wp_body_open() and wp_footer() let core and future plugins insert assets or markup. after_setup_theme enables title management, HTML5 and a primary menu location. Assign a menu under Appearance or use the built-in fallback links.

From functions.php, these lines limit the public main search query to listing pages. The surrounding callback checks is_admin(), is_main_query() and is_search(). The fallback ID prevents a missing catalog from exposing all top-level pages.

```php
$query->set( 'post_type', 'page' );
$query->set( 'post_parent', estate_catalog_id() ?: -1 );
```

From template-parts/listings.php, the loop sets up each post so template tags such as the_title() and the_permalink() use that listing. The reset restores the original page context.

```php
while ( $homes->have_posts() ) {
    $homes->the_post();
    get_template_part('template-parts/card');
}
wp_reset_postdata();
```

The wp_enqueue_scripts action registers assets in dependency order. The last argument loads this script in the footer. jQuery is provided by WordPress.

```php
wp_enqueue_script( 'estatehub', get_theme_file_uri( 'assets/site.js' ), [ 'jquery' ], '1.0', true );
```

Use esc_html() for plain text, esc_url() for links and esc_attr() for attribute values. The facts partial reads a single metadata value and escapes the final output.

```php
echo esc_html( get_post_meta(get_the_ID(),$key,true) . " $unit" );
```

## Database and editing

The configuration uses DB_NAME estatehub_db, DB_HOST 127.0.0.1:3307, DB_USER estatehub and prefix wp_. The account has database-specific privileges. The password and randomized authentication keys live only in the ignored wp-config.php. Never commit that file, SQL exports or local login files. The existing siteforge_db belongs to another project.

| Table | Examples |
| --- | --- |
| wp_posts | Page title, body, slug, status and post_parent. |
| wp_postmeta | location, kind, price, beds, baths, area and photo keyed by post ID. |
| wp_options | Active theme, site URL, home page ID and permalink format. |
| wp_users and wp_usermeta | Login records and capabilities. |

In Pages, edit a property title and description. For a new listing, create a published page with Properties as its parent. Enable the editor's Custom Fields panel or use WP-CLI to set the seven keys. Store price and area with grouping commas and without units. Use an existing photo key from estate_photo() or add a licensed JPEG and map its filename. Include the type and location in the description for keyword search. The type and city shortcuts, homepage copy, testimonials and sample contact details live in the theme. The first three properties are featured automatically.

## Rebuilding from Git on a clean machine

Git tracks custom code, documentation and theme assets. Core, default themes, uploads, credentials and database contents are local. Back up a live site's files and database separately. These steps recreate the sample only.

1. Use a clean EstateHub directory with this project's tracked files. Install PHP with mysqli, WordPress core, MySQL and WP-CLI. This PC has a complete core package at `%LOCALAPPDATA%\SiteForge\pkg1\wordpress`. Copy core into the new directory, skipping bundled plugins and preserving the estatehub theme. Create wp-content/plugins if missing. Adjust runtime paths in the launcher for a different machine.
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
Invoke-EstateWp plugin list
.\start-local.ps1
```

4. Draft the default sample page and Hello World post in the dashboard if desired. The seed uses wp_insert_post() with meta_input, sets the static front page with update_option() and refreshes permalink rules once. It aborts on duplicate slugs. Run it only on a fresh database.

## Plugins and next phase

[Plugin inventory](docs/plugins/README.md) records zero installed plugins. There are no plugin-specific files to maintain yet. Phase 2 plans include Custom Post Type UI for a property content type, Advanced Custom Fields for structured editing, Contact Form 7 for inquiries and a custom EstateHub plugin for filtering. Migrate the page data and update queries and templates when introducing that content type. Update this README and the inventory with every change. Add one file per plugin when installed.

## Interview practice

**Why use pages now?** A parent page and six child pages give WordPress editable content and stable URLs with little setup. A dedicated post type later separates listings from general pages and supports its own admin workflow.

**What is the difference between an action and a filter?** An action runs work at a hook, such as enqueueing scripts. A filter returns a value, such as the selected template path.

**Why use pre_get_posts?** It adjusts the query before WordPress asks MySQL for results. Guarding it prevents changes to dashboard and secondary queries.

**What is the Loop?** WordPress checks for another post using have_posts(), then the_post() makes that post available to template tags.

**Why reset post data?** A secondary query changes the global post. Restoring it keeps later tags tied to the original page.

**How does keyword search differ from filtering?** Text search finds matching words. A price range requires numeric comparisons on normalized values. A display string like 4,850,000 needs conversion before numeric filtering.

**Why enqueue jQuery?** WordPress manages script order and avoids a second copy. The ready callback provides a local dollar alias.

**How would you handle an inquiry safely?** Add form processing in Phase 2, validate fields on the server, escape output, configure spam protection and test actual mail delivery before advertising it.

**What belongs in a plugin?** Features and data registration that should survive a theme switch. Layout and styling belong in the theme.

## Photos

The local JPEGs are illustrative [Unsplash](https://unsplash.com/license) images. Each filename preserves its source ID. For example, [the hero photograph](https://images.unsplash.com/photo-1600585154340-be6161a56a0c) is stored as 1600585154340-be6161a56a0c.jpg. Use the same URL pattern for the other files. They do not represent actual properties for sale.

