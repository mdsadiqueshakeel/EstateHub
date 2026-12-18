<?php
// Run via WP-CLI before setup-properties.php, in a separate invocation.
if ( PHP_SAPI !== 'cli' || ! defined('WP_CLI') || ! WP_CLI ) {
    http_response_code(403);
    exit;
}
if ( ! function_exists('acf_import_field_group') || ! function_exists('cptui_register_single_post_type') ) {
    WP_CLI::error('Activate ACF and CPT UI first.');
}
$common = [
    'public'=>'true', 'publicly_queryable'=>'true', 'show_ui'=>'true',
    'show_in_menu'=>'true', 'show_in_nav_menus'=>'true', 'show_in_rest'=>'false',
    'query_var'=>'true', 'rewrite'=>'true', 'rewrite_withfront'=>'false',
    'description'=>'', 'labels'=>[],
];
$types = get_option('cptui_post_types', []);
$types['property'] ??= $common + [
    'name'=>'property', 'label'=>'Properties', 'singular_label'=>'Property',
    'hierarchical'=>'false', 'has_archive'=>'true', 'rewrite_slug'=>'properties',
    'has_archive_string'=>'properties', 'menu_icon'=>'dashicons-building',
    'supports'=>['title','editor','thumbnail','revisions'], 'taxonomies'=>[],
];
update_option('cptui_post_types', $types);
$tax = get_option('cptui_taxonomies', []);
foreach ( ['property_type'=>'Property Type','property_location'=>'Location'] as $key=>$name ) {
    $tax[$key] ??= $common + [
        'name'=>$key, 'label'=>$name.'s', 'singular_label'=>$name,
        'hierarchical'=>'true', 'object_types'=>['property'],
        'show_admin_column'=>'true', 'rewrite_slug'=>str_replace('_','-',$key),
    ];
}
update_option('cptui_taxonomies', $tax);

if ( ! acf_get_field_group('group_estatehub') ) {
    $fields = [];
    foreach ( [
        'price'=>['Property price (USD)','number'],
        'beds'=>['Bedrooms','number'], 'baths'=>['Bathrooms','number'],
        'area'=>['Property area (sq ft)','number'], 'address'=>['Address','text'],
        'status'=>['Property status','select',['For sale','For rent','Sold']],
        'furnishing'=>['Furnishing status','select',['Unspecified','Furnished','Semi-furnished','Unfurnished']],
        'featured'=>['Featured property','true_false'],
        'amenities'=>['Amenities','checkbox',['Pool','Garden','Terrace','Study','Parking','Gym']],
    ] as $name=>$spec ) {
        $choices = $spec[2] ?? [];
        $fields[] = [
            'key'=>'field_eh_'.$name, 'name'=>$name, 'label'=>$spec[0], 'type'=>$spec[1],
            'required'=>in_array($name,['price','beds','baths','area','address','status'],true),
            'min'=>0, 'step'=>1, 'choices'=>array_combine($choices,$choices),
        ];
    }
    acf_import_field_group([
        'key'=>'group_estatehub','title'=>'Property details','fields'=>$fields,
        'location'=>[[['param'=>'post_type','operator'=>'==','value'=>'property']]],
    ]);
}
WP_CLI::success('Schema saved. Run setup-properties.php next.');
