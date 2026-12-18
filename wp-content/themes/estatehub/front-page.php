<?php get_header(); ?>
<section class="hero">
<div class="slides"><?php foreach ( ['160058','161349','151291'] as $i=>$photo ) estate_photo($photo,'',!$i); ?></div>
<div class="wrap">
<div class="eyebrow">Curated real estate</div>
<h1>Find a place<br>to call <em>home.</em></h1>
<p>Explore exceptional homes in sought-after neighborhoods.</p>
<div class="row">
<?php get_search_form(); ?>
<div class="controls">
<span aria-live="polite">01</span><i></i>03
<button aria-label="Previous photograph"><?php estate_icon('arrow'); ?></button>
<button aria-label="Next photograph"><?php estate_icon('arrow'); ?></button>
</div>
</div>
</div>
</section>
<section class="wrap block">
<div class="eyebrow">Our selection</div>
<div class="row heading"><h2>Featured properties</h2><a class="link" href="<?php echo esc_url(home_url('/properties/')); ?>">View all properties <?php estate_icon('arrow'); ?></a></div>
<?php get_template_part('template-parts/listings'); ?>
</section>
<section class="tint"><div class="wrap block">
<h2>Browse by property type</h2>
<div class="grid types">
<?php foreach ( get_terms(['taxonomy'=>'property_type']) as $term ) : ?>
<a class="row" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?> <?php estate_icon('up'); ?></a>
<?php endforeach; ?>
</div>
</div></section>
<section class="wrap block">
<h2>Popular locations</h2>
<div class="grid locations">
<?php
// Build all location covers from one list, using WordPress's primed term cache.
$covers = [];
$homes = get_posts(['post_type'=>'property','numberposts'=>-1,'has_password'=>false]);
foreach ( $homes as $home ) {
    if ( ! has_post_thumbnail($home) ) continue;
    $cities = get_the_terms($home,'property_location');
    if ( ! is_array($cities) ) continue;
    foreach ( $cities as $term ) $covers[$term->term_id] ??= $home->ID;
}
foreach ( get_terms(['taxonomy'=>'property_location','orderby'=>'count','order'=>'DESC']) as $city ) :
?>
<a class="picture" href="<?php echo esc_url(get_term_link($city)); ?>">
<?php if ( isset($covers[$city->term_id]) ) echo get_the_post_thumbnail($covers[$city->term_id],'large');
else estate_photo('detail'); ?>
<h3><?php echo esc_html($city->name); ?> <?php estate_icon('up'); ?></h3></a>
<?php endforeach; ?>
</div>
</section>
<section class="wrap split">
<?php estate_photo('about','Contemporary home with a garden'); ?>
<div><div class="eyebrow">About EstateHub</div><h2>Homes with character.</h2>
<p>From a light-filled loft in Tribeca to a garden retreat in Coral Gables, we select homes for the way they feel to live in.</p>
<a class="link" href="<?php echo esc_url(home_url('/about/')); ?>">More about us <?php estate_icon('arrow'); ?></a></div>
</section>
<section class="wrap block quotes">
<div class="eyebrow">Testimonials · Sample content</div>
<div><blockquote>“We wanted a quiet street and a kitchen big enough for Sunday lunch. They understood both.”<cite>Elena R. · Miami</cite></blockquote>
<blockquote>“The first shortlist gave us a reason to explore a neighborhood we’d overlooked.”<cite>James L. · Los Angeles</cite></blockquote></div>
</section>
<?php get_footer(); ?>
