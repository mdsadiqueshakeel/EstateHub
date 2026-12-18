<?php
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'style', 'script' ] );
    register_nav_menu( 'primary', 'Main navigation' );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'estatehub', get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );
    wp_enqueue_script( 'estatehub', get_theme_file_uri( 'assets/site.js' ), [ 'jquery' ], '1.0', true );
} );

add_action('pre_get_posts', function ($query) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set('post_type','property');
    }
});

function estate_value($name) {
    return function_exists('get_field') ? get_field($name) : get_post_meta(get_the_ID(),$name,true);
}

function estate_image($size = 'large') {
    if ( has_post_thumbnail() ) the_post_thumbnail($size);
    else estate_photo('detail');
}

function estate_price() {
    echo esc_html('$'.number_format_i18n((int)estate_value('price')).(estate_value('status')==='For rent' ? ' / mo' : ''));
}

function estate_photo( $key, $alt = '', $eager = false ) {
    $images = [
        '160058'=>'1600585154340-be6161a56a0c', '161349'=>'1613490493576-7fde63acd811',
        '160060'=>'1600607687920-4e2a09cf159d', '160059'=>'1600596542815-ffad4c1539a9',
        '151291'=>'1512917774080-9991f1c4c750', '160056'=>'1600566753086-00f18fb6b3ea',
        'about'=>'1600047509807-ba8f99d2cdde', 'LA'=>'1534190760961-74e8c1c5c3da',
        'NY'=>'1534430480872-3498386e7856', 'Miami'=>'1514214246283-d427a95c5d2f',
        'detail'=>'1511818966892-d7d671e672a2',
    ];
    $file = $images[$key] ?? $images['detail'];
    printf( '<img src="%s" alt="%s" loading="%s">', esc_url( get_theme_file_uri( "assets/$file.jpg" ) ), esc_attr( $alt ), $eager ? 'eager' : 'lazy' );
}

function estate_icon( $name ) {
    $paths = [
        'logo'=>'M2 22V10L12 2l10 8v12M7 22V12l5-4 5 4v10M12 22v-8',
        'arrow'=>'M4 12h16m-7-7 7 7-7 7', 'up'=>'M5 19 19 5M6 5h13v13',
        'search'=>'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'pin'=>'M20 10q0 5-8 12Q4 15 4 10a8 8 0 1 1 16 0M15 10a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'bed'=>'M2 20V6m0 11h20v3m0-3v-5q0-3-3-3h-8v5H2m0-5h6v5',
        'bath'=>'M2 12h20M4 12q0 7 5 7h6q5 0 5-7M5 12V6q0-5 5-2l1 2M7 19v2m10-2v2',
        'area'=>'M3 10V3h7m4 0h7v7m0 4v7h-7m-4 0H3v-7M8 16l8-8m-5 0h5v5',
        'menu'=>'M2 8h20M2 16h20',
    ];
    echo '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="' . esc_attr( $paths[$name] ) . '"/></svg>';
}

function estate_links() {
    echo '<ul>';
    foreach ( [ ''=>'Home', 'properties'=>'Properties', 'about'=>'About Us', 'contact'=>'Contact Us' ] as $slug=>$label ) {
        $current = $slug ? is_page( $slug ) : is_front_page();
        printf( '<li><a %s href="%s">%s</a></li>', $current ? 'aria-current="page"' : '', esc_url( home_url( '/' . $slug ) . ( $slug ? '/' : '' ) ), esc_html( $label ) );
    }
    echo '</ul>';
}

function estate_form($name) {
    $id = (int)get_option('estatehub_form_'.$name);
    if ( $id && shortcode_exists('contact-form-7') ) {
        echo '<p>Local demo · Use sample details only. External delivery is disabled.</p>';
        echo do_shortcode('[contact-form-7 id="'.$id.'"]');
    } else {
        echo '<p>Inquiries are currently unavailable.</p>';
    }
}
