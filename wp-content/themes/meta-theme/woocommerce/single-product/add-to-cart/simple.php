<?php

/**
 * Simple product add to cart
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/add-to-cart/simple.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */
// form add to cart
defined('ABSPATH') || exit;

global $product;

if (! $product->is_purchasable()) {
	return;
}

echo wc_get_stock_html($product); // WPCS: XSS ok.

if ($product->is_in_stock()) : ?>

	<?php do_action('woocommerce_before_add_to_cart_form'); ?>

	<form class="cart flex flex-col items-start gap-4" action="<?php echo esc_url(apply_filters('woocommerce_add_to_cart_form_action', $product->get_permalink())); ?>" method="post" enctype='multipart/form-data'>
		<?php do_action('woocommerce_before_add_to_cart_button'); ?>

		<div class="flex gap-10 mb-2.5 items-center">
			<span>Quantity: </span>
			<?php
			do_action('woocommerce_before_add_to_cart_quantity');

			woocommerce_quantity_input(
				array(
					'min_value'   => apply_filters('woocommerce_quantity_input_min', $product->get_min_purchase_quantity(), $product),
					'max_value'   => apply_filters('woocommerce_quantity_input_max', $product->get_max_purchase_quantity(), $product),
					'input_value' => isset($_POST['quantity']) ? wc_stock_amount(wp_unslash($_POST['quantity'])) : $product->get_min_purchase_quantity(), // WPCS: CSRF ok, input var ok.
				)
			);

			do_action('woocommerce_after_add_to_cart_quantity');
			?>
		</div>
		<div class="w-full flex flex-col gap-4">
			<button type="submit"
				name="add-to-cart"
				value="<?php echo esc_attr($product->get_id()); ?>"
				class="flex-1 !px:6 md:!px-4 !py-[14px] !rounded-xl !bg-white !border !border-red !text-[var(--text-color-red)] !font-semibold hover:!bg-[var(--button-color-red)] hover:!text-white !transition-all !duration-300 !shadow-lg single_add_to_cart_button button alt<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>">
				<?php echo esc_html($product->single_add_to_cart_text()); ?>
			</button>
			<button type="button"
				value="<?php echo esc_attr($product->get_id()); ?>"
				class="buy_now_button flex-1 px-6 md:px-4 py-2 cursor-pointer rounded-xl bg-[var(--button-color-red)] border !border-white text-white font-semibold hover:bg-white hover:text-[var(--text-color-red)] transition-all duration-300 shadow-lg text-center flex items-center justify-center">
				Buy Now
			</button>

		</div>

		<?php do_action('woocommerce_after_add_to_cart_button'); ?>
	</form>

	<?php do_action('woocommerce_after_add_to_cart_form'); ?>

<?php else: ?>
	<button type="button"
		class="w-full !px-6 md:!px-4 !py-2 !rounded-xl !bg-gray-400 !text-white !font-semibold cursor-not-allowed">
		Out of Stock
	</button>
<?php endif; ?>