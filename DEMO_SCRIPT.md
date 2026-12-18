# Five-minute EstateHub demonstration

## Before you start

Run start-local.ps1. Open [Home](http://127.0.0.1:8091/), [Properties](http://127.0.0.1:8091/properties/), [admin listings](http://127.0.0.1:8091/wp-admin/edit.php?post_type=property) and [Plugins](http://127.0.0.1:8091/wp-admin/plugins.php) in separate tabs. Sign in before sharing your screen. Keep credentials and configuration files closed. Check that Bayview Residence is still priced at $3,980,000. Record the actual starting price if it differs.

## 0:00–0:30 · Introduction

“EstateHub is a real estate catalog built with WordPress, PHP and MySQL. I built it for a small agency whose staff need to publish homes without changing code. Visitors can compare prices and room counts, narrow results without reloading the page and send a question about a particular home. I built the theme and the filtering plugin. The six listings are fictional, so I can demonstrate a complete edit safely.”

## 0:30–1:00 · Homepage

Change the hero photo once. Scroll to Featured properties, then show the category and city links. Explain that the Featured field controls eligibility and the first three flagged properties appear in ID order. A WordPress featured image is the listing photograph.

## 1:00–1:50 · Dynamic listings and AJAX

Open Properties. Show six results. Choose Villa to get two, then Miami to get Bayview Residence. Type 3000000 in Max price to show the empty state. Reset to six. Reapply Villa and Miami. Point to the unchanged browser URL. If asked, show the admin-ajax.php request in the Network panel and its count and HTML response.

## 1:50–2:20 · Individual property

Open Bayview Residence. Show the image, price, address, room counts, taxonomy links and amenities. Scroll to the inquiry reference. Submit the blank form to show required-field feedback. Explain that a local mail catcher verified the reference. Do not promise delivery to a real inbox.

## 2:20–3:00 · WordPress admin and plugins

Show the four active plugins. CPT UI registers Properties and two taxonomies. ACF supplies the nine fields. Contact Form 7 handles contact and inquiry submissions. The custom plugin handles live search. Open Properties → Bayview Residence → Edit. Point to its city, type, numeric price and image.

## 3:00–4:00 · One-minute architecture explanation

“WordPress routes a property URL to single-property.php. The editor stores the title and description in wp_posts. ACF stores facts such as price in wp_postmeta, and WordPress links the home to its city and type through the term relationship tables. My theme reads those values and shares one property card between the homepage, archive and search results.

“When someone changes a filter, jQuery waits briefly, cancels an older browser request and posts the form to admin-ajax.php. Both public and signed-in requests use the same PHP handler. It verifies a nonce, checks values and builds a WP_Query for public homes. Taxonomy conditions match the city and type. Numeric metadata comparisons handle prices and bedrooms. PHP renders the card template and sends HTML and a count as JSON. JavaScript updates the grid in place.”

## 4:00–4:45 · Prove the edit

Change the price to 3990000 and click Update. Reload the listing tab and point to $3,990,000. The reload demonstrates the saved edit. Live filtering is a separate interaction. Restore the original numeric value in admin, click Update again and verify the original price on the public page.

## 4:45–5:00 · Close

“I tested the editor, media upload, filters and local inquiry delivery. I also reduced the homepage transfer from about 2.54 MB to 0.83 MB in a mobile Lighthouse comparison. The source and setup guides are on GitHub.”

## Likely follow-ups

- **Why numeric storage?** Commas and currency symbols interfere with numeric comparisons. Formatting belongs in the template.
- **Why a custom plugin?** The query rules and AJAX route stay separate from the theme's layout.
- **Does the nonce authorize edits?** No. The endpoint is read-only. Administrator changes use WordPress permissions.
- **Where would you start if results were wrong?** Compare the selected term IDs, raw price and AJAX response with the stored listing.
- **What limits scale?** The demo returns every match. Pagination and measured database profiling would come first.
