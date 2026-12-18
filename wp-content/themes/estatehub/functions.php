<?php
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [ 'search-form', 'style', 'script' ] );
    register_nav_menu( 'primary', 'Main navigation' );
} );

add_action( 'wp_enqueue_scripts', function () {
    if ( ! is_page('contact') && ! is_singular('property') ) {
        wp_dequeue_script('contact-form-7');
        wp_dequeue_style('contact-form-7');
    }
    wp_enqueue_style( 'estatehub', get_stylesheet_uri(), [], filemtime( get_stylesheet_directory() . '/style.css' ) );
    wp_enqueue_script( 'estatehub', get_theme_file_uri( 'assets/site.js' ), [ 'jquery' ], '1.1', true );
}, 30 );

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

// Only the visible hero slide competes for the initial download.
function estate_photo( $key, $alt = '', $eager = false ) {
    $id = ['about'=>'160004', 'detail'=>'151181'][$key] ?? $key;
    $small = get_theme_file_uri("assets/$id-900.webp");
    $large = get_theme_file_uri("assets/$id-1800.webp");
    $defer = ! $eager && in_array($key, ['161349','151291'], true);
    $prefix = $defer ? 'data-' : '';
    $sizes = in_array($key, ['about','detail'], true) ? '(max-width: 820px) 90vw, 44vw' : '100vw';
    ?>
    <img alt="<?php echo esc_attr($alt); ?>" width="900" height="<?php echo $key === 'about' ? 755 : 600; ?>"
        sizes="<?php echo esc_attr($sizes); ?>"
        <?php echo $prefix; ?>srcset="<?php echo esc_url($small); ?> 900w, <?php echo esc_url($large); ?> 1800w"
        <?php echo $prefix; ?>src="<?php echo esc_url($large); ?>"
        <?php echo $eager ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
    <?php
}

add_action('wp_head', function () {
    if ( is_404() || is_search() ) return;
    $description = 'Explore homes for sale and rent in Los Angeles, Miami and New York with EstateHub.';
    if ( is_singular('property') || is_page(['contact','about']) ) {
        $description = wp_trim_words(wp_strip_all_tags(get_post_field('post_content',get_queried_object_id())), 24);
    } elseif ( is_tax() ) {
        $description = 'Explore '.single_term_title('',false).' listings and compare property details on EstateHub.';
    } elseif ( is_post_type_archive('property') ) {
        $description = 'Find your next home by location, price, bedrooms, property type and status on EstateHub.';
    }
    printf('<meta name="description" content="%s">', esc_attr($description));
});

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
        $current = $slug ? is_page($slug) : is_front_page();
        if ( $slug === 'properties' ) {
            $current = is_post_type_archive('property') || is_singular('property') || is_tax() || is_search();
        }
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
