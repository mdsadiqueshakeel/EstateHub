<?php get_header(); the_post(); ?>
<article class="wrap block">
<a class="link" href="<?php echo esc_url(home_url('/properties/')); ?>">← All properties</a>
<div class="row title"><h1><?php the_title(); ?></h1><h3>$<?php echo esc_html(get_post_meta(get_the_ID(),'price',true)); ?></h3></div>
<?php estate_photo(get_post_meta(get_the_ID(),'photo',true),get_the_title(),true); ?>
<div class="copy">
<?php get_template_part('template-parts/facts'); the_content(); ?>
<a class="btn" href="<?php echo esc_url(home_url('/contact/')); ?>">Get in touch <?php estate_icon('up'); ?></a>
</div></article>
<?php get_footer(); ?>
