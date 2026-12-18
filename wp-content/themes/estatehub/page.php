<?php get_header(); the_post(); ?>
<section class="wrap block split">
<div><div class="eyebrow">EstateHub</div><h1><?php the_title(); ?></h1>
<?php the_content(); if ( is_page('contact') ) : ?>
<p><strong>Demo only</strong> · Online inquiries are coming in Phase 2. This sample address does not receive mail.</p>
<strong>hello@estatehub.example</strong>
<?php else : ?>
<a class="btn" href="<?php echo esc_url(home_url('/properties/')); ?>">Explore properties <?php estate_icon('arrow'); ?></a>
<?php endif; ?></div>
<?php estate_photo(is_page('contact')?'detail':'about','',true); ?>
</section>
<?php get_footer(); ?>
