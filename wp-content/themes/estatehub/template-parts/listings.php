<div class="grid">
<?php
$homes = new WP_Query([
    'post_type'=>'property','posts_per_page'=>3,'orderby'=>'ID','order'=>'ASC',
    'meta_query'=>[['key'=>'featured','value'=>'1']],
]);
while ( $homes->have_posts() ) {
    $homes->the_post();
    get_template_part('template-parts/card');
}
wp_reset_postdata();
?>
</div>
