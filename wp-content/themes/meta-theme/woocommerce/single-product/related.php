<?php

/**
 * Template: Related Products (Slider)
 * Path: yourtheme/woocommerce/single-product/related.php
 */

if (! defined('ABSPATH')) {
	exit;
}




if ($related_products) : ?>
	<section class="related products py-4">

		<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
			<?php foreach ($related_products as $related_product) :
				$post_object = get_post($related_product->get_id());
				setup_postdata($GLOBALS['post'] = $post_object);
			?>
				<div class="product-item">
					<?php wc_get_template_part('content', 'product'); ?>
				</div>
			<?php endforeach; ?>
		</div>

	</section>
<?php
endif;

wp_reset_postdata();
?>