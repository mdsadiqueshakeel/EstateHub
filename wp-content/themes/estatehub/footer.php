</main>
<footer><div class="wrap">
<?php if ( ! is_page('contact') ) : ?>
<div class="row cta"><h2>Let’s find your next home.</h2><a class="outline" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact us <?php estate_icon('up'); ?></a></div>
<?php endif; ?>
<div class="row"><?php get_template_part('template-parts/brand'); estate_links(); ?></div>
<small>© <?php echo esc_html(wp_date('Y')); ?> EstateHub · Interview demo · All listings and prices are fictional.</small>
</div></footer>
<?php wp_footer(); ?>
</body></html>
