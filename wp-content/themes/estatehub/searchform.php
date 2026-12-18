<form role="search" action="<?php echo esc_url(home_url('/')); ?>" method="get">
<?php estate_icon('pin'); ?>
<input type="search" name="s" aria-label="Property keywords" required placeholder="City, area, or property name" value="<?php the_search_query(); ?>">
<button class="btn" aria-label="Search properties"><?php estate_icon('search'); ?><span>Search</span></button>
</form>

