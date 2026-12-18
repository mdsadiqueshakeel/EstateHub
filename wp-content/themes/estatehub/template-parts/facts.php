<div class="facts">
<?php foreach ( [ 'beds'=>['bed','Beds'], 'baths'=>['bath','Baths'], 'area'=>['area','sq ft'] ] as $key=>[$icon,$unit] ) : ?>
<span><?php estate_icon($icon); echo esc_html( number_format_i18n((int)estate_value($key)) . " $unit" ); ?></span>
<?php endforeach; ?>
</div>
