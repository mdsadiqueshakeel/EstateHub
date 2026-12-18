<?php
/*
Plugin Name: EstateHub Property Filter
Description: Live property search for the EstateHub theme.
Version: 1.0
*/
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', function () {
    if ( ! ( is_post_type_archive('property') || is_tax(['property_type','property_location']) || is_search() ) ) return;
    wp_enqueue_style('eh-filter', plugins_url('filter.css',__FILE__), ['estatehub'], '1.1');
    wp_enqueue_script('eh-filter', plugins_url('filter.js',__FILE__), ['jquery'], '1.0', true);
});

function eh_status_choices() {
    $field = function_exists('acf_get_field') ? acf_get_field('field_eh_status') : null;
    return $field['choices'] ?? [];
}

function eh_matches($input) {
    $args = ['post_type'=>'property','post_status'=>'publish','posts_per_page'=>-1,
        'has_password'=>false,'orderby'=>'ID','order'=>'ASC'];
    foreach ( ['keyword','property_type','property_location','min','max','beds','status'] as $key ) {
        if ( isset($input[$key]) && ! is_string($input[$key]) ) return new WP_Error('invalid','Invalid filter.');
        $value = trim($input[$key] ?? '');
        if ( $value === '' ) continue;
        if ( $key === 'keyword' ) {
            if ( strlen($value) > 256 ) return new WP_Error('length','Please shorten your search.');
            $args['s'] = sanitize_text_field($value);
        } elseif ( $key === 'status' ) {
            if ( ! isset(eh_status_choices()[$value]) ) return new WP_Error('status','Choose a valid status.');
            $args['meta_query'][] = ['key'=>'status','value'=>sanitize_text_field($value)];
        } else {
            $number = filter_var($value,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
            if ( $number === false ) return new WP_Error('number','Enter non-negative whole numbers.');
            if ( in_array($key,['property_type','property_location'],true) ) {
                if ( ! $number || ! term_exists($number,$key) ) return new WP_Error('term','Unknown location or type.');
                $args['tax_query'][] = ['taxonomy'=>$key,'terms'=>$number];
            } else {
                $args['meta_query'][] = [
                    'key'=>$key==='beds' ? 'beds' : 'price', 'value'=>$number,
                    'type'=>'NUMERIC','compare'=>$key==='max' ? '<=' : '>=',
                ];
            }
        }
    }
    if ( ($input['max'] ?? '') !== '' && (int)($input['min'] ?? 0) > (int)$input['max'] ) {
        return new WP_Error('range','Minimum price must not exceed maximum price.');
    }
    return new WP_Query($args);
}

function eh_cards($query) {
    if ( ! $query->have_posts() ) echo '<p>No matching homes. Try fewer filters.</p>';
    while ( $query->have_posts() ) {
        $query->the_post();
        get_template_part('template-parts/card');
    }
    wp_reset_postdata();
}

add_action('wp_ajax_eh_filter','eh_filter_ajax');
add_action('wp_ajax_nopriv_eh_filter','eh_filter_ajax');
function eh_filter_ajax() {
    if ( $_SERVER['REQUEST_METHOD'] !== 'POST' ) {
        wp_send_json_error('Use POST for property search.',405);
    }
    if ( ! is_string($_POST['nonce'] ?? null) || ! check_ajax_referer('eh_filter','nonce',false) ) {
        wp_send_json_error('Search session expired. Refresh this page.',403);
    }
    $query = eh_matches(wp_unslash($_POST));
    if ( is_wp_error($query) ) wp_send_json_error($query->get_error_message(),400);
    ob_start();
    eh_cards($query);
    wp_send_json_success(['html'=>ob_get_clean(),'count'=>$query->post_count]);
}

add_shortcode('estatehub_filter',function () {
    $initial = ['keyword'=>get_search_query(false)];
    if ( is_tax() ) $initial[get_queried_object()->taxonomy] = (string)get_queried_object_id();
    $query = eh_matches($initial);
    if ( is_wp_error($query) ) return '<p>'.esc_html($query->get_error_message()).'</p>';
    ob_start();
    require __DIR__.'/form.php';
    return ob_get_clean();
});
