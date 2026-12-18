# Advanced Custom Fields Free

## Purpose and setup

ACF gives the property editor labeled controls and validation. Install advanced-custom-fields 6.8.13.1, activate CPT UI, then run setup-schema.php through WP-CLI once. Its acf_import_field_group() call creates the editable Property details group (group_estatehub) only when absent. In ACF → Field Groups, the location rule is Post Type equals Property. No Pro fields are needed.

| Name | Control | Usage |
| --- | --- | --- |
| price | Number | Whole USD, monthly for rentals |
| beds, baths | Two numbers | Non-negative whole counts |
| area | Number | Whole square feet |
| address | Text | Card and detail location line |
| status | Select | For sale, For rent or Sold |
| furnishing | Select | Unspecified, Furnished, Semi-furnished or Unfurnished |
| featured | True / false | Homepage eligibility |
| amenities | Checkbox | Pool, Garden, Terrace, Study, Parking or Gym |

Keep field names and keys stable. Status choices supply the filter dropdown. Featured images use the core media picker. The editor should assign taxonomy terms separately from the address.

## Data flow and examples

WordPress stores the group and field definitions as acf-field-group and acf-field records in wp_posts. ACF uses editor hooks, including acf/validate_save_post and acf/save_post, to validate and save values. A price of 4850000 is stored as text under price in wp_postmeta. The companion _price row references field_eh_price. Checkboxes use a serialized array, which get_field() formats back into a PHP array.

The [migration](../../setup-properties.php) strips display commas, derives amenities from the description and writes each field by its key to create the reference on first save.

```php
foreach ( $values as $key=>$value ) update_field('field_eh_'.$key,$value,$id);
```

In the theme's functions.php, estate_value() uses the loop's current post.

```php
return function_exists('get_field') ? get_field($name) : get_post_meta(get_the_ID(),$name,true);
```

The homepage uses this WP_Query argument in template-parts/listings.php.

```php
'meta_query'=>[['key'=>'featured','value'=>'1']],
```

Visitors see formatted values in card.php, facts.php and single-property.php. A price filter adds a NUMERIC meta_query against price. Browsing reads from the database. Only a save changes the listing.

## Interview questions

**Why avoid dollar signs in storage?** Numeric comparison needs a plain value. The theme adds currency and separators on output.

**What is a field key?** It identifies the field definition. A field name identifies the value on a post. The underscore reference connects them.

**Why use a native featured image?** WordPress handles attachments, previews, generated sizes and responsive markup. The post stores the media ID in _thumbnail_id.
