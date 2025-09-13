<?php

/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */


if (! defined('ABSPATH')) {
	exit;
}

do_action('woocommerce_before_checkout_form', $checkout);


// If checkout registration is disabled and not logged in, the user cannot checkout.
if (! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in()) {
	echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce')));
	return;
}

?>
<div class="pb-[40px] mt-[56px] w-[95%] md:w-full mx-auto">
	<div class="breadcrumb py-6 md:max-w-[1200px] md:m-auto">
		<?php woocommerce_breadcrumb(); ?>
	</div>
	<div class="max-w-[1200px] m-auto">
		<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__('Checkout', 'woocommerce'); ?>">

			<?php if ($checkout->get_checkout_fields()) : ?>

				<?php do_action('woocommerce_checkout_before_customer_details'); ?>

				<div class="flex md:flex-row gap-6 flex-col items-start " id="customer_details">
					<div class="md:flex-2/3 bg-[#323232] p-6 rounded-xl shadow-lg">
						<?php do_action('woocommerce_checkout_billing'); ?>
					</div>
					<div class="md:flex-1 w-full bg-[#323232] p-6 rounded-xl shadow-lg">
						<h3 class="text-xl font-semibold">Order Summary</h3>
						<div class="order-summary rounded-xl shadow-lg">
							<div class="max-h-[300px] h-auto overflow-y-auto custom-scroll pt-4 pr-2">
								<?php foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
									$_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
									$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
									if ($_product && $_product->exists() && $cart_item['quantity'] > 0) :
										$thumbnail = $_product->get_image('thumbnail');
										$product_name = $_product->get_name();
										$product_price = WC()->cart->get_product_price($_product);
										$product_count = $cart_item['quantity'];
								?>
										<div class="flex gap-4 mb-4 w-full p-2 bg-[#565656c2] rounded-lg items-center">
											<div class="thumbnail-checkout relative w-28 h-16 shadow-sm shadow-[#5876b1]/50 rounded-lg flex items-center justify-center">
												<?php echo $thumbnail; ?>
												<div class="absolute top-[-10px] right-[-10px] bg-[#b15858] text-white text-xs px-2 rounded-full">
													<span class="text-sm"><?php echo $product_count; ?></span>
												</div>
											</div>
											<div class="flex gap-2 justify-between w-[80%]">
												<div class="font-bold text-sm line-clamp-2 w-full max-w-[85px]"><?php echo $product_name; ?></div>
												<span class=""><?php echo $product_price; ?></span>
											</div>
										</div>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>


							<div class="mt-4 pt-4  space-y-1">
								<hr class="border-[#3c3c3c] mb-4">
								<div class="flex justify-between">
									<span>Price</span>
									<span><?php echo wc_price(WC()->cart->get_subtotal()); ?></span>
								</div>
								<?php if (WC()->cart->get_discount_total() > 0) : ?>
									<div class="flex justify-between ">
										<span>Sale Discount</span>
										<span class="text-red-400"><?php echo wc_price(WC()->cart->get_discount_total()); ?></span>
									</div>
								<?php endif; ?>


								<!-- <?php if (WC()->cart->get_coupons()) : ?>
								<?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?>
									<div class="flex justify-between text-green-400">
										<span>Coupon: <?php echo esc_html($code); ?></span>
										<span>-<?php echo wc_price(WC()->cart->get_coupon_discount_amount($code)); ?></span>
									</div>
								<?php endforeach; ?>
							<?php endif; ?> -->

							</div>
							<div class="pt-4">
								<hr class="border-[#3c3c3c] mb-4">
								<div class="flex justify-between">
									<span class="text-lg font-bold">Total</span>
									<span class="font-bold"><?php wc_cart_totals_order_total_html(); ?></span>
								</div>
							</div>
						</div>
					</div>
				</div>

				<?php do_action('woocommerce_checkout_after_customer_details'); ?>

			<?php endif; ?>

			<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

			<!-- <h3 id="order_review_heading"><?php esc_html_e('Your order', 'woocommerce'); ?></h3> -->

			<?php do_action('woocommerce_checkout_before_order_review'); ?>

			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action('woocommerce_checkout_order_review'); ?>
			</div>

			<?php do_action('woocommerce_checkout_after_order_review'); ?>

		</form>
	</div>
</div>

<?php do_action('woocommerce_after_checkout_form', $checkout); ?>