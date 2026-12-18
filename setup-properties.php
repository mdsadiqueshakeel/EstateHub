<?php
if ( PHP_SAPI !== 'cli' || ! defined('WP_CLI') || ! WP_CLI ) {
    http_response_code(403);
    exit;
}
if ( ! post_type_exists('property') || ! taxonomy_exists('property_location') || ! acf_get_field('field_eh_price') ) {
    WP_CLI::error('Check plugin activation and run setup-schema.php first.');
}
$catalog = get_page_by_path('properties');
if ( ! $catalog ) WP_CLI::error('Phase 1 catalog missing.');
$pages = get_pages(['parent'=>$catalog->ID, 'sort_column'=>'ID']);
foreach ( $pages as $i=>$page ) {
    $id = $page->ID;
    $meta = get_post_meta($id);
    if ( empty($meta['photo'][0]) || empty($meta['kind'][0]) ) continue;
    $address = $meta['location'][0];
    $city = trim(explode(',', $address)[1]);
    $files = glob(get_stylesheet_directory().'/assets/'.intval($meta['photo'][0]).'*.jpg');
    if ( count($files)!==1 ) WP_CLI::error("Missing image for $id");
    if ( ! has_post_thumbnail($id) ) {
        $tmp = wp_tempnam($files[0]);
        copy($files[0],$tmp);
        $image = media_handle_sideload(['name'=>basename($files[0]),'tmp_name'=>$tmp],$id,$page->post_title);
        if ( is_wp_error($image) ) WP_CLI::error($image->get_error_message());
        set_post_thumbnail($id,$image);
    }
    foreach ( ['property_type'=>$meta['kind'][0], 'property_location'=>$city] as $taxonomy=>$term ) {
        $result = wp_set_object_terms($id,$term,$taxonomy);
        if ( is_wp_error($result) ) WP_CLI::error($result->get_error_message());
    }
    $amenities = [];
    foreach ( ['Pool','Garden','Terrace','Study'] as $item ) {
        if ( stripos($page->post_content,$item)!==false ) $amenities[] = $item;
    }
    $values = ['address'=>$address,'status'=>'For sale','featured'=>$i<3,
        'furnishing'=>'Unspecified','amenities'=>$amenities];
    foreach ( ['beds','baths','price','area'] as $key ) {
        $values[$key] = (int) str_replace(',','',$meta[$key][0]);
    }
    foreach ( $values as $key=>$value ) update_field('field_eh_'.$key,$value,$id);
    $saved = wp_update_post(['ID'=>$id,'post_parent'=>0,'post_type'=>'property'],true);
    if ( is_wp_error($saved) ) WP_CLI::error($saved->get_error_message());
    WP_CLI::log("$id $page->post_title");
}
foreach ( ['property_type','property_location'] as $taxonomy ) {
    wp_update_term_count_now(get_terms(['taxonomy'=>$taxonomy,'hide_empty'=>false,'fields'=>'tt_ids']),$taxonomy);
}
if ( ! get_pages(['parent'=>$catalog->ID]) ) wp_update_post(['ID'=>$catalog->ID,'post_status'=>'draft']);
flush_rewrite_rules(false);
