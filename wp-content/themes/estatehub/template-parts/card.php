<a class="card" href="<?php the_permalink(); ?>">
<div class="picture"><?php estate_image(); ?><small><?php echo esc_html(estate_value("status")); ?></small></div>
<div class="row"><h3><?php the_title(); ?></h3><strong><?php estate_price(); ?></strong></div>
<div class="place"><?php estate_icon('pin'); echo esc_html(estate_value('address')); ?></div>
<?php get_template_part('template-parts/facts'); ?>
</a>
