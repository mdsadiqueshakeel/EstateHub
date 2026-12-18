<?php get_header(); the_post(); ?>
<article class="wrap block">
<a class="link" href="<?php echo esc_url(get_post_type_archive_link('property')); ?>">← All properties</a>
<div class="row title"><h1><?php the_title(); ?></h1><h3><?php estate_price(); ?></h3></div>
<?php estate_image('full'); ?>
<div class="copy">
<?php get_template_part('template-parts/facts'); ?>
<p><strong><?php echo esc_html(estate_value('address')); ?></strong><br>
<?php echo esc_html(estate_value('status')); ?> · <?php the_terms(get_the_ID(),'property_type'); ?> · <?php the_terms(get_the_ID(),'property_location'); ?></p>
<?php the_content(); ?>
<p>Furnishing · <?php echo esc_html(estate_value('furnishing')); ?></p>
<?php if ( estate_value('amenities') ) : ?>
<p>Amenities · <?php echo esc_html(implode(', ',(array)estate_value('amenities'))); ?></p>
<?php endif; ?>
<a class="btn" href="<?php echo esc_url(home_url('/contact/')); ?>">Get in touch <?php estate_icon('up'); ?></a>
</div></article>
<?php get_footer(); ?>
