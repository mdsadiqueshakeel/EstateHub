<?php get_header(); ?>
<section class="wrap block">
<div class="eyebrow">The collection</div>
<h1><?php echo is_tax() ? esc_html(single_term_title('',false)) : 'Properties'; ?></h1>
<?php get_search_form(); ?>
<div class="grid">
<?php while ( have_posts() ) { the_post(); get_template_part('template-parts/card'); } ?>
</div>
<?php the_posts_pagination(); ?>
</section>
<?php get_footer(); ?>
