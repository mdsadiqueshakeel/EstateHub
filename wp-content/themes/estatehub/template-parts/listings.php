<div class="grid">
<?php
$homes = new WP_Query( [
    'post_type'=>'page', 'post_parent'=>estate_catalog_id() ?: -1,
    'posts_per_page'=>is_front_page() ? 3 : -1, 'orderby'=>'ID', 'order'=>'ASC',
] );
while ( $homes->have_posts() ) {
    $homes->the_post();
    get_template_part('template-parts/card');
}
wp_reset_postdata();
?>
</div>
