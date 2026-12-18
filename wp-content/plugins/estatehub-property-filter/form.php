<?php defined('ABSPATH') || exit; ?>
<form id="eh-filter" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="post">
<input type="hidden" name="action" value="eh_filter">
<?php wp_nonce_field('eh_filter','nonce',false); ?>
<label>Keywords<input type="search" name="keyword" placeholder="Name or description" value="<?php echo esc_attr($initial['keyword']); ?>"></label>
<?php foreach ( ['property_type'=>'Property type','property_location'=>'Location'] as $key=>$label ) : ?>
<label><?php echo esc_html($label); ?>
<select name="<?php echo esc_attr($key); ?>"><option value="">All</option>
<?php foreach ( get_terms(['taxonomy'=>$key]) as $term ) : ?>
<option value="<?php echo (int)$term->term_id; ?>" <?php selected($term->term_id,$initial[$key] ?? ''); ?>><?php echo esc_html($term->name); ?></option>
<?php endforeach; ?>
</select></label>
<?php endforeach; ?>
<label>Status<select name="status"><option value="">All</option>
<?php foreach ( eh_status_choices() as $key=>$label ) : ?>
<option value="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></option>
<?php endforeach; ?>
</select></label>
<?php foreach ( ['min'=>'Min price ($)','max'=>'Max price ($)','beds'=>'Min bedrooms'] as $key=>$label ) : ?>
<label><?php echo esc_html($label); ?><input name="<?php echo esc_attr($key); ?>" type="number" min="0" step="1" placeholder="Any"></label>
<?php endforeach; ?>
<button type="button" class="btn">Reset filters</button>
</form>
<div role="status" id="eh-count"><?php echo (int)$query->post_count; ?> <?php echo $query->post_count === 1 ? 'result' : 'results'; ?></div>
<div class="grid" id="eh-results"><?php eh_cards($query); ?></div>
