<?php
// Run with wp eval-file on a fresh site. Existing pages are never updated.
if ( PHP_SAPI !== 'cli' || ! defined('WP_CLI') || ! WP_CLI ) {
    http_response_code(403);
    exit;
}

function estate_seed_page( $slug, $title, $copy, $parent = 0, $facts = [] ) {
    if ( get_page_by_path( $parent ? "properties/$slug" : $slug ) ) {
        WP_CLI::error( "Page already exists: $slug" );
    }
    $id = wp_insert_post( [
        'post_title' => $title, 'post_name' => $slug, 'post_content' => $copy,
        'post_status' => 'publish', 'post_type' => 'page', 'post_parent' => $parent,
        'meta_input' => $facts,
    ], true );
    if ( is_wp_error( $id ) ) WP_CLI::error( $id->get_error_message() );
    return $id;
}

$home = estate_seed_page( 'home', 'Home', '' );
$catalog = estate_seed_page( 'properties', 'Properties', '' );
estate_seed_page( 'about', 'About Us', 'We look at homes through the rhythm of an ordinary day. Where does the morning light land? Is there room around the table for one more guest? Our collection brings together distinctive homes across Los Angeles, New York and Miami, with those small details in mind.' );
estate_seed_page( 'contact', 'Contact Us', 'Have a home in mind? Include the property name and your preferred viewing dates in your email.' );

$listings = [
    [ 'Solana Villa', 'Beverly Hills, Los Angeles', 'Villa', '4,850,000', 5, 4, '4,280', '161349', 'A pool runs along the terrace of this hillside villa. Sliding doors open the living room to an outdoor dining space framed by palms.' ],
    [ 'Hudson Loft', 'Tribeca, New York', 'Apartment', '2,395,000', 3, 2, '2,140', '160060', 'Pale finishes and a generous open living space give this loft a quiet character. A separate study looks out over the neighborhood.' ],
    [ 'Palm Grove', 'Coral Gables, Miami', 'House', '3,650,000', 4, 3, '3,760', '160059', 'A shaded entry leads into a family home arranged around the garden. Upstairs, the main suite has its own reading corner.' ],
    [ 'Canyon House', 'Brentwood, Los Angeles', 'House', '5,250,000', 5, 5, '4,920', '160058', 'Warm timber and broad windows connect the main rooms to a private garden. A guest suite sits apart from the bedrooms upstairs.' ],
    [ 'Bayview Residence', 'South Beach, Miami', 'Villa', '3,980,000', 4, 4, '3,540', '151291', 'Long afternoons on the terrace are the focus of this coastal villa. The kitchen opens onto a sheltered outdoor lounge.' ],
    [ 'Parkside Flat', 'Chelsea, New York', 'Apartment', '1,825,000', 2, 2, '1,620', '160056', 'A bright kitchen anchors this compact city apartment. Two bedrooms sit at opposite ends of the hall for privacy.' ],
];
foreach ( $listings as $row ) {
    [ $name, $location, $kind, $price, $beds, $baths, $area, $photo, $copy ] = $row;
    estate_seed_page( sanitize_title( $name ), $name, "$kind in $location. $copy", $catalog,
        compact( 'location', 'kind', 'price', 'beds', 'baths', 'area', 'photo' ) );
}
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $home );
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules( false );
