<?php

/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.0.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart'); ?>


<div class="pb-[40px] mt-[56px] w-[95%] md-w-full mx-auto">
	<div class="breadcrumb py-6 md:max-w-[1200px] md:m-auto ">
		<?php
		woocommerce_breadcrumb();
		?>
	</div>
	<div class="md:flex-row md:items-start md:gap-6 flex flex-col gap-10 md:max-w-[1200px] md:m-auto ">
		<div class="flex-3/4 px-4 bg-[#323232] rounded-2xl pb-4 border border-gray-700">
			<form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
				<?php do_action('woocommerce_before_cart_table'); ?>
				<div class="p-4 border-b border-[#3f4753]">
					<h2 class="text-2xl font-bold text-gray-100">Shopping Cart</h2>
					<p class="text-gray-400 mt-1"><?php echo count(WC()->cart->get_cart()) ?> items in your cart</p>
				</div>
				<div class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">

					<div>
						<?php do_action('woocommerce_before_cart_contents'); ?>

						<?php
						foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
							$_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
							$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);
							/**
							 * Filter the product name.
							 *
							 * @since 2.1.0
							 * @param string $product_name Name of the product in the cart.
							 * @param array $cart_item The product in the cart.
							 * @param string $cart_item_key Key for the product in the cart.
							 */
							$product_name = apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key);

							if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
								$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
						?>
								<div class="p-4 flex flex-col md:flex-row md:justify-between border-b border-[#3f4753] woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
									<div class="flex md:gap-6 gap-2">
										<div class="product-thumbnail relative border border-[#515962] rounded-xl">
											<div class="product-remove items-center flex justify-center">
												<?php
												echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
													'woocommerce_cart_item_remove_link',
													sprintf(
														'<a role="button" href="%s" class="remove absolute top-0 right-0  text-white  !flex items-center justify-center z-10" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
														esc_url(wc_get_cart_remove_url($cart_item_key)),
														/* translators: %s is the product name */
														esc_attr(sprintf(__('Remove %s from cart', 'woocommerce'), wp_strip_all_tags($product_name))),
														esc_attr($product_id),
														esc_attr($_product->get_sku())
													),
													$cart_item_key
												);
												?>
											</div>

											<div class="product-thumbnail border-0 border-[#374453] rounded-xl">
												<?php
												/**
												 * Filter the product thumbnail displayed in the WooCommerce cart.
												 *
												 * This filter allows developers to customize the HTML output of the product
												 * thumbnail. It passes the product image along with cart item data
												 * for potential modifications before being displayed in the cart.
												 *
												 * @param string $thumbnail     The HTML for the product image.
												 * @param array  $cart_item     The cart item data.
												 * @param string $cart_item_key Unique key for the cart item.
												 *
												 * @since 2.1.0
												 */
												$thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);

												if (! $product_permalink) {
													echo $thumbnail; // PHPCS: XSS ok.
												} else {
													printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail); // PHPCS: XSS ok.
												}
												?>
											</div>
										</div>

										<div scope="row" class="product-name py-1 flex flex-col justify-between " data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
											<div class="md:text-xl font-bold md:line-clamp-2 line-clamp-1">
												<?php
												if (! $product_permalink) {
													echo wp_kses_post($product_name . '&nbsp;');
												} else {
													/**
													 * This filter is documented above.
													 *
													 * @since 2.1.0
													 */
													echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
												}

												do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);

												// Meta data.
												echo wc_get_formatted_cart_item_data($cart_item); // PHPCS: XSS ok.

												// Backorder notification.
												if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
													echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
												}
												?>
											</div>

											<div class="md:text-xl font-semibold text-[#ff0000]">
												<?php
												echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); // PHPCS: XSS ok.
												?>
											</div>
										</div>
									</div>
									<div class="product-quantity flex flex-col gap-2 justify-end items-end" data-title="<?php esc_attr_e('Quantity', 'woocommerce'); ?>">
										<div class="font-bold">
											<?php
											echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // PHPCS: XSS ok.
											?>
										</div>
										<?php
										if ($_product->is_sold_individually()) {
											$min_quantity = 1;
											$max_quantity = 1;
										} else {
											$min_quantity = 0;
											$max_quantity = $_product->get_max_purchase_quantity();
										}

										$product_quantity = woocommerce_quantity_input(
											array(
												'input_name'   => "cart[{$cart_item_key}][qty]",
												'input_value'  => $cart_item['quantity'],
												'max_value'    => $max_quantity,
												'min_value'    => $min_quantity,
												'product_name' => $product_name,
											),
											$_product,
											false
										);
										echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // PHPCS: XSS ok.
										?>
									</div>
								</div>
						<?php
							}
						}
						?>

						<?php do_action('woocommerce_cart_contents'); ?>

						<!-- <div>
						<div class="actions"> -->
						<div class="py-4">
							<?php if (wc_coupons_enabled()) { ?>
								<div class="coupon flex md:flex-row flex-col gap-2">
									<label for="coupon_code" class="screen-reader-text "><?php esc_html_e('Coupon:', 'woocommerce'); ?></label> <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" />
									<button type="submit" class="!bg-[#af0101] !text-white hover:!bg-[#af01019d] px-14 button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_html_e('Apply coupon', 'woocommerce'); ?></button>
									<?php do_action('woocommerce_cart_coupon'); ?>
								</div>
							<?php } ?>
						</div>
						<button type="submit" class="!hidden !bg-[#20374a] button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>

						<?php do_action('woocommerce_cart_actions'); ?>

						<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
						<?php do_action('woocommerce_after_cart_contents'); ?>
					</div>
				</div>
				<?php do_action('woocommerce_after_cart_table'); ?>
			</form>
		</div>
		<div class="">
			<?php do_action('woocommerce_before_cart_collaterals'); ?>

			<div class="flex-1 p-4 rounded-2xl bg-[#323232] border border-gray-700">
				<?php
				/**
				 * Cart collaterals hook.
				 *
				 * @hooked woocommerce_cross_sell_display
				 * @hooked woocommerce_cart_totals - 10
				 */
				do_action('woocommerce_cart_collaterals');
				?>
			</div>

			<?php do_action('woocommerce_after_cart'); ?>
		</div>

	</div>

</div>