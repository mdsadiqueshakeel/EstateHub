<a class="card" href="<?php the_permalink(); ?>">
<div class="picture"><?php estate_photo(get_post_meta(get_the_ID(),'photo',true), get_the_title()); ?><small>For sale</small></div>
<div class="row"><h3><?php the_title(); ?></h3><strong>$<?php echo esc_html(get_post_meta(get_the_ID(),'price',true)); ?></strong></div>
<div class="place"><?php estate_icon('pin'); echo esc_html(get_post_meta(get_the_ID(),'location',true)); ?></div>
<?php get_template_part('template-parts/facts'); ?>
</a>
