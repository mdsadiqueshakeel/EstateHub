<?php get_header(); ?>
<section class="wrap block">
<?php if ( is_search() ) : ?>
<div class="eyebrow">Property search</div><h1>Results for “<?php the_search_query(); ?>”</h1>
<?php get_search_form(); ?>
<?php endif; ?>
<?php if ( have_posts() ) : ?>
<div class="grid">
<?php while ( have_posts() ) : the_post();
    if ( is_search() ) get_template_part('template-parts/card');
    else { the_title('<h1>','</h1>'); the_content(); }
endwhile; ?>
</div>
<?php the_posts_pagination(); else : ?>
<h2><?php echo is_404() ? 'Page not found' : 'No matching homes'; ?></h2>
<a class="link" href="<?php echo esc_url(home_url('/properties/')); ?>">Browse all properties <?php estate_icon('arrow'); ?></a>
<?php endif; ?>
</section>
<?php get_footer(); ?>
