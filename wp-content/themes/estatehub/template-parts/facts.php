<div class="facts">
<?php foreach ( [ 'beds'=>['bed','Beds'], 'baths'=>['bath','Baths'], 'area'=>['area','sq ft'] ] as $key=>[$icon,$unit] ) : ?>
<span><?php estate_icon($icon); echo esc_html( get_post_meta(get_the_ID(),$key,true) . " $unit" ); ?></span>
<?php endforeach; ?>
</div>
