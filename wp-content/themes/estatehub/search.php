<?php
if ( ! shortcode_exists('estatehub_filter') ) {
    require get_theme_file_path('index.php');
    return;
}
get_header(); ?>
<section class="wrap block">
<div class="eyebrow">Property search</div><h1>Search properties</h1>
<?php echo do_shortcode('[estatehub_filter]'); ?>
</section>
<?php get_footer(); ?>
