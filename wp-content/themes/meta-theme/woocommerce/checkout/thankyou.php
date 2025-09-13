<?php

/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 8.1.0
 *
 * @var WC_Order $order
 */

defined('ABSPATH') || exit;
?>

<div class="woocommerce-order pt-12 flex flex-col items-center justify-center gap-6 max-w-[1200px] mx-auto">

	<?php
	if ($order) :

		do_action('woocommerce_before_thankyou', $order->get_id());
	?>

		<?php if ($order->has_status('failed')) : ?>

			<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php esc_html_e('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce'); ?></p>

			<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions">
				<a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="button pay"><?php esc_html_e('Pay', 'woocommerce'); ?></a>
				<?php if (is_user_logged_in()) : ?>
					<a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="button pay"><?php esc_html_e('My account', 'woocommerce'); ?></a>
				<?php endif; ?>
			</p>

		<?php else : ?>

			<?php wc_get_template('checkout/order-received.php', array('order' => $order)); ?>

			<div class="flex flex-wrap gap-4 my-5 w-full">
				<div class="bg-[#1d293d] text-white p-6 rounded-xl flex flex-col items-center text-center flex-1 min-w-[180px] border border-slate-700">
					<span class="text-gray-400  mb-1.5 uppercase tracking-wide"><?php esc_html_e('Order number', 'woocommerce'); ?></span>
					<span class=" font-bold"><?php echo esc_html($order->get_order_number()); ?></span>
				</div>

				<div class="bg-[#1d293d] text-white p-6 rounded-xl flex flex-col items-center text-center flex-1 min-w-[180px] border border-slate-700">
					<span class="text-gray-400  mb-1.5 uppercase tracking-wide"><?php esc_html_e('Date', 'woocommerce'); ?></span>
					<span class=" font-bold"><?php echo esc_html(wc_format_datetime($order->get_date_created())); ?></span>
				</div>

				<div class="bg-[#1d293d] text-white p-6 rounded-xl flex flex-col items-center text-center flex-1 min-w-[180px] border border-slate-700">
					<span class="text-gray-400  mb-1.5 uppercase tracking-wide"><?php esc_html_e('Email', 'woocommerce'); ?></span>
					<span class=" font-bold"><?php echo esc_html($order->get_billing_email()); ?></span>
				</div>

				<div class="bg-[#1d293d] text-white p-6 rounded-xl flex flex-col items-center text-center flex-1 min-w-[180px] border border-slate-700">
					<span class="text-gray-400  mb-1.5 uppercase tracking-wide"><?php esc_html_e('Total', 'woocommerce'); ?></span>
					<span class="font-bold text-green-500"><?php echo wp_kses_post($order->get_formatted_order_total()); ?></span>
				</div>

				<?php if ($order->get_payment_method_title()) : ?>
					<div class="bg-[#1d293d] text-white p-6 rounded-xl flex flex-col items-center text-center flex-1 min-w-[180px] border border-slate-700">
						<span class="text-gray-400  mb-1.5 uppercase tracking-wide"><?php esc_html_e('Payment method', 'woocommerce'); ?></span>
						<span class=" bg-[#204ccc8f] px-2 py-0.5 rounded"><?php echo wp_kses_post($order->get_payment_method_title()); ?></span>
					</div>
				<?php endif; ?>
			</div>


		<?php endif; ?>

		<!-- <?php do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id()); ?> -->
		<?php do_action('woocommerce_thankyou', $order->get_id()); ?>

	<?php else : ?>

		<?php wc_get_template('checkout/order-received.php', array('order' => false)); ?>

	<?php endif; ?>

</div>