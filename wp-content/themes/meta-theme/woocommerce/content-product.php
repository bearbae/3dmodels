<?php

/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

defined('ABSPATH') || exit;

global $product;

// Check if the product is a valid WooCommerce product and ensure its visibility before proceeding.
if (! is_a($product, WC_Product::class) || ! $product->is_visible()) {
	return;
}
?>



<li <?php wc_product_class('', $product); ?>>
	<?php
	do_action('woocommerce_before_shop_loop_item');
	?>

	<div class="product-thumb-wrapper relative group">
		<?php
		do_action('woocommerce_before_shop_loop_item_title');
		?>
		<div class=" absolute top-2 right-0">
			<div class="bg-black/50 p-1 rounded-l-[3px] text-sm text-center ">
				<?php woocommerce_template_loop_price(); ?>
			</div>
		</div>
		<div class=" absolute bottom-7 right-6 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
			<a href="<?php echo esc_url($product->add_to_cart_url()); ?>"
				data-quantity="1"
				class="ajax_add_to_cart add_to_cart_button !w-8 !h-8 !rounded-full bg-red-700 flex items-center justify-center"
				data-product_id="<?php echo esc_attr($product->get_id()); ?>"
				data-product_sku="<?php echo esc_attr($product->get_sku()); ?>"
				data-product_image="<?php echo wp_get_attachment_image_url($product->get_image_id(), 'thumbnail'); ?>"
				aria-label="<?php echo sprintf(esc_attr__('Add %s to your cart', 'woocommerce'), esc_attr($product->get_name())); ?>"
				rel="nofollow">
				<img class="!w-4 !h-4 !m-0 object-cover" src="<?php echo get_template_directory_uri(); ?>/assets/icons/cart.png" />
			</a>
		</div>
	</div>

	<?php
	do_action('woocommerce_shop_loop_item_title');
	// do_action('woocommerce_after_shop_loop_item_title');
	do_action('woocommerce_after_shop_loop_item');
	?>
</li>