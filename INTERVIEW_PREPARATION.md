# EstateHub interview preparation

Use these 48 questions for short spoken answers. Follow the [source reference](docs/WORDPRESS_FUNCTIONS.md) for exact lines and the [demo script](DEMO_SCRIPT.md) for the live sequence.

## WordPress and architecture

**1. What problem does EstateHub solve?**

A real estate team can publish homes without editing code. Visitors narrow the catalog and inquire about the home they are viewing.

**2. Why WordPress?**

Its editor, authentication, media library, URL routing and query API cover most of this project. Custom code focuses on presentation and filtering.

**3. What runs a local request?**

The Windows launcher starts PHP on 8091 and uses MySQL on 3307. router.php serves existing files directly and sends pretty URLs to WordPress.

**4. What happens after index.php loads?**

WordPress loads configuration and plugins, initializes the theme, parses the URL, runs the main query and selects a template. The browser receives HTML and requests assets.

**5. What belongs to the theme?**

Page layout, CSS, typography, navigation, cards, image presentation and script loading. The theme calls plugin APIs to obtain data.

**6. What belongs to a plugin?**

Reusable behavior such as filtering, form processing or content registration. The custom filter returns the theme's card markup, so this particular integration depends on that partial.

**7. How is the homepage selected?**

setup.php sets show_on_front and page_on_front. WordPress selects front-page.php for the front page.

**8. Which templates serve the property URLs?**

archive-property.php handles /properties/. single-property.php handles individual slugs. taxonomy.php delegates to the archive layout.

**9. How do search and missing pages differ?**

search.php renders the filter with the initial keyword. WordPress falls back to index.php on an unknown route and sets HTTP 404.

**10. Why use template parts?**

The homepage, archive and AJAX callback share this line. A change to the card therefore affects all three.

```php
get_template_part('template-parts/card');
```

## Hooks and content

**11. What is an action?**

A callback triggered at a named event. after_setup_theme enables native thumbnails, and wp_enqueue_scripts schedules CSS and JavaScript.

**12. What is a filter?**

A callback that receives a value and returns a replacement. The search integration uses the pre_get_posts action to mutate a query object. The word “filter” in the plugin's name describes the visitor feature.

**13. Why does the theme use priority 30?**

The callback needs to run after Contact Form 7 queues its assets so it can remove them on routes without forms.

**14. Why use wp_head and wp_footer?**

They execute hooks where WordPress and plugins print assets and metadata. Omitting wp_footer could prevent the live filter script from appearing.

**15. How is a property different from a standard page?**

It is a wp_posts record with post_type property, an editor menu, taxonomy terms, fields and archive routing. The display template follows the post type.

**16. What does CPT UI persist?**

Its definitions live in wp_options. On init the plugin reads them and registers the property type and taxonomies with core.

**17. What if CPT UI is deactivated?**

The records remain. Routes and controls depending on the registrations stop working. Restore the plugin and check permalinks.

**18. Why use two taxonomies?**

Property type groups homes such as villas. Location groups cities. These are reusable terms with archives, unlike a unique street address.

**19. How were duplicates avoided?**

setup-properties.php updates the original rows, keeping IDs 8–13 and their slugs. The old catalog page becomes a draft.

**20. What does ACF provide?**

Nine editor controls with types and validation. The free edition supports all the number, text, select, true/false and checkbox fields used here.

**21. What is the difference between price and _price?**

price stores the numeric text. _price holds the ACF reference field_eh_price. The migration uses the field key for the first write.

```php
foreach ( $values as $key=>$value ) update_field('field_eh_'.$key,$value,$id);
```

**22. Why use the native featured image?**

The _thumbnail_id points to a media attachment. WordPress generates sizes and responsive markup. The Featured property ACF toggle controls homepage eligibility independently.

## PHP, MySQL and the Loop

**23. Where are properties stored?**

In estatehub_db.wp_posts. Rows in wp_postmeta reference the post ID. Each property has many metadata rows.

**24. How does a home belong to Miami?**

wp_terms supplies the name. wp_term_taxonomy ties the term to property_location. wp_term_relationships links that taxonomy record to the property's object ID.

**25. How do user accounts relate to listings?**

wp_posts.post_author identifies a wp_users account. Roles and capabilities are stored through wp_usermeta. Core checks editing permissions.

**26. What is WP_Query?**

A WordPress class that translates arguments into a database query and exposes methods for iterating the results. The homepage uses a secondary instance.

**27. What does the Loop do?**

have_posts() checks for a next row. the_post() advances and sets the current post so the_title() and other template tags read the right data.

**28. Why call wp_reset_postdata()?**

It restores the main post after the featured or AJAX Loop changes global state.

**29. Why guard pre_get_posts?**

Without the dashboard and main-query checks, the following change could affect unrelated queries.

```php
$query->set('post_type','property');
```

**30. Why use NUMERIC for price?**

Meta values are stored as text. Numeric comparison orders 100 above 20. The theme adds commas and currency symbols at display time.

**31. How do criteria combine?**

The query uses tax_query for type and city and meta_query for price, minimum bedrooms and exact status. Default AND relations require every selected criterion.

**32. How does PHP handle a missing ACF function?**

estate_value() checks function_exists and falls back to get_post_meta. That fallback supplies raw values. The field editor and status choices still depend on ACF.

**33. What is output buffering for?**

The card partial prints HTML. ob_start captures that output and ob_get_clean returns it as a string for the JSON response.

## AJAX, forms and security

**34. What is a shortcode?**

A registered tag that runs a PHP callback and substitutes its returned markup. The archive executes the following line.

```php
echo do_shortcode('[estatehub_filter]');
```

**35. How does the user filter without reloading?**

jQuery observes changes, serializes the form and posts to admin-ajax.php. The response updates the grid and result count in the current document.

**36. Why debounce and abort?**

A 260 ms delay groups rapid changes. Aborting an older browser request reduces the chance of stale results replacing newer ones. It cannot guarantee the server stopped work.

**37. Why register two AJAX hooks?**

WordPress dispatches authenticated and anonymous requests separately. Both use the same read-only handler.

```php
add_action('wp_ajax_eh_filter','eh_filter_ajax');
add_action('wp_ajax_nopriv_eh_filter','eh_filter_ajax');
```

**38. What does the nonce prove?**

It checks a time-limited token for the expected action. WordPress nonces can be reused and guest tokens can be shared. They do not prove identity or grant permissions.

**39. Where is authorization checked?**

The public endpoint restricts results to published, unprotected homes. Core controls admin editing. A custom write handler would need a capability check for the target object and request verification.

**40. Validation, sanitization or escaping?**

Validation rejects invalid prices or unknown terms. sanitize_text_field cleans keywords. esc_html, esc_attr and esc_url encode output for the appropriate HTML context.

**41. How are errors communicated?**

An invalid token returns 403, a non-POST request returns 405 and malformed criteria return 400. A valid empty search returns success with zero results.

**42. How does Contact Form 7 know the property?**

The shortcode renders inside the Loop. CF7 receives the container post ID and expands [_post_title], [_post_id] and [_post_url] in the inquiry email.

**43. What did the mail test establish?**

A temporary SMTP receiver captured both messages locally. The inquiry included the test listing's name, reference and link. External delivery remains unverified.

## Debugging, performance and Git

**44. How would you debug a blank grid?**

Inspect the network response, HTTP code and JSON first. Check the active plugins, nonce, selected term IDs, template part and PHP logs. Compare against a reset search.

**45. Which optimization had the clearest measurable result?**

Home transfer fell from 2,537,859 to 832,720 bytes with responsive WebP, deferred slides and conditional assets. The bundled change reduced measured LCP from 9.17 to 3.58 seconds.

**46. What do FCP, LCP and CLS mean?**

FCP marks the first painted content. LCP measures when the largest visible content element paints. CLS measures unexpected layout movement. Both audited routes measured zero CLS.

**47. How would a much larger catalog change the query design?**

Paginate results, select only necessary data and profile numeric metadata queries. This demo loads all matches and builds location covers in a single batch.

**48. How do you restore and verify a Git checkout?**

Install core and the three external plugins, create private configuration and run the setup scripts in order. Use a private database and uploads backup for later edits. Compare git rev-parse HEAD to git ls-remote origin refs/heads/main and check git status.
