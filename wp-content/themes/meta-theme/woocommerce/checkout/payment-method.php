<?php

/**
 * Output a single payment method
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/payment-method.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.5.0
 */

if (! defined('ABSPATH')) {
	exit;
}
?>
<li class="border border-[#505a70b3] cursor-pointer hover:bg-gray-600/30 p-4 rounded-xl wc_payment_method payment_method_<?php echo esc_attr($gateway->id); ?>">
	<div class="flex items-center gap-2">
		<input id="payment_method_<?php echo esc_attr($gateway->id); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr($gateway->id); ?>" <?php checked($gateway->chosen, true); ?> data-order_button_text="<?php echo esc_attr($gateway->order_button_text); ?>" />

		<label for="payment_method_<?php echo esc_attr($gateway->id); ?>" class="payment-header">
			<span class="payment-icon"><?php echo $gateway->get_icon(); ?></span>
			<span class="payment-title"><?php echo $gateway->get_title(); ?></span>
		</label>
	</div>


	<div class="w-[80%] m-auto p-3 rounded-xl" <?php if (! $gateway->chosen) echo 'style="display:none;"'; ?>>
		<?php if ($gateway->has_fields() || $gateway->get_description()) : ?>
			<?php $gateway->payment_fields(); ?>
		<?php endif; ?>
	</div>
</li>