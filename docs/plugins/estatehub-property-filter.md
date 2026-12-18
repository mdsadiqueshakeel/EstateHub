# EstateHub Property Filter 1.0

## Purpose and configuration

This custom plugin lets a visitor narrow a small catalog without a page reload. Activate estatehub-property-filter after the theme, CPT UI and ACF are ready. No API key or settings page is required. The theme's archive-property.php, taxonomy.php and search.php render `[estatehub_filter]`. The homepage hero navigates to the search page once. Refinements there run live.

## Source tour

In [wp-content/plugins/estatehub-property-filter](../../wp-content/plugins/estatehub-property-filter/)

- estatehub-property-filter.php registers the shortcode, enqueues assets on catalog routes, validates filters, builds WP_Query and returns JSON.
- form.php renders inputs, a nonce, a live count and the first server-rendered results. A taxonomy or search URL preselects its initial criterion.
- filter.js waits 260 ms after input, cancels a pending request and posts serialized values. It updates the results grid and status message. Reset clears visible controls while preserving the action and nonce.
- filter.css uses a responsive grid and dims results during loading.

Actual PHP registrations

```php
add_action('wp_ajax_eh_filter','eh_filter_ajax');
add_action('wp_ajax_nopriv_eh_filter','eh_filter_ajax');
```

Actual JavaScript request and rendering

```js
request = $.post(form.attr('action'), form.serialize())
    .done(function ({data}) {
        results.html(data.html);
        count.text(data.count + (data.count === 1 ? ' result' : ' results'));
    })
```

## Request and database flow

1. WordPress dispatches action eh_filter at admin-ajax.php to the signed-in or public hook. The handler requires POST (405 for other methods). check_ajax_referer('eh_filter','nonce',false) rejects an invalid token with HTTP 403.
2. eh_matches() accepts only known fields. It rejects keywords longer than 256 bytes, arrays, negative or malformed integers, nonexistent terms, unrecognized statuses and reversed price ranges. It sanitizes text after wp_unslash(). Invalid criteria produce HTTP 400.
3. WP_Query reads published, unprotected property rows in wp_posts. Keyword s searches titles, excerpts and descriptions. tax_query joins wp_term_relationships and wp_term_taxonomy for selected type and location. WordPress resolves IDs through term data. meta_query compares price and beds numerically in wp_postmeta and uses exact status. Filters combine with AND. Price bounds are inclusive. Beds means at least that many.
4. eh_cards() buffers the theme's template-parts/card.php HTML, then restores global post data. wp_send_json_success() sends the markup and count. Escaping happens in the card and field templates before HTML insertion. The live search never updates database rows.

Example test: Villa, Miami, 3000000 to 4000000, four bedrooms minimum, For sale and Bayview returns just Bayview Residence. An unknown keyword returns zero with a recovery hint. Reset returns all six. Filter changes are temporary and do not rewrite the URL.

## Interview questions

**Why two actions?** WordPress dispatches logged-in and anonymous AJAX requests through separate hooks.

**Is the nonce a permission check?** No. The endpoint only returns public data. A write endpoint would also need capability checks.

**Why debounce and abort?** Fewer requests run while typing and a previous response cannot replace newer matches.

**How would the design change for many properties?** The demo fetches all matches. A larger site should paginate first, then measure query cost and consider indexing or caching.
