<?php

/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;


$full_description = apply_filters('the_content', get_the_content());

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
// do_action('woocommerce_before_single_product');

if (post_password_required()) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>


<div id="product-<?php the_ID(); ?>" class="bg-white flex md:flex-row flex-col content-product " <?php wc_product_class('', $product); ?>>

	<div class="md:w-[70%] w-full flex flex-col gap-6 px-2 pb-6 md:px-8 text-black md:pb-10">
		<div class=" breadcrumb pt-6 line-clamp-2">
			<?php
			woocommerce_breadcrumb();
			?>
		</div>
		<?php
		/**
		 * Hook: woocommerce_before_single_product_summary.
		 *
		 * @hooked woocommerce_show_product_sale_flash - 10
		 * @hooked woocommerce_show_product_images - 20
		 */
		do_action('woocommerce_before_single_product_summary');
		?>
		<div class="custom-description-content  hidden md:block">
			<h3 class="text-xl font-semibold"><?php ((get_locale() === 'vi') ? 'Mô tả' : 'Description') ?></h3>
			<hr class="border border-[#d9d9d9] my-4" />
			<div class="custom-ul relative">
				<div id="description-content" class=" max-h-80 overflow-hidden transition-all duration-300">
					<?php echo wpautop(wp_kses_post($full_description)); ?>
					<div id="fade-overlay" class="absolute bottom-[36px] left-0 w-full h-20 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
				</div>
				<button id="toggle-btn" class="text-blue-600 cursor-pointer mt-4"
					data-showmore="<?php echo (get_locale() === 'vi') ? 'Xem thêm' : 'Show more'; ?>"
					data-showless="<?php echo (get_locale() === 'vi') ? 'Thu gọn' : 'Show less'; ?>">
					<?php echo (get_locale() === 'vi') ? 'Xem thêm' : 'Show more'; ?>
				</button>
			</div>
		</div>
		<div class="custom-description-content  hidden md:block">
			<h3 class="text-xl font-semibold "><?= (get_locale() === 'vi') ? 'Đánh giá sản phẩm' : 'Product reviews' ?></h3>
			<?php
			comments_template();
			?>
		</div>
		<div class="hidden md:block">
			<?php
			$args = array(
				'taxonomy'   => 'product_cat',
				'orderby'    => 'name',
				'order'      => 'ASC',
				'parent'     => '',
				'hide_empty' => false,
			);

			$product_categories = get_terms($args);

			if (! empty($product_categories) && ! is_wp_error($product_categories)) {
				echo '<div class="mt-4">';
				echo '<strong class="block mb-4">';
				echo (get_locale() === 'vi') ? 'Tất cả thể loại' : 'All Categories';
				echo '</strong>';
				echo '<div class="flex flex-wrap gap-2">';
				foreach ($product_categories as $cat) {
					if ($cat->slug === 'uncategorized') {
						continue;
					}
					$cat_link = add_query_arg('product_cat', $cat->slug, wc_get_page_permalink('shop'));
					echo '<a href="' . esc_url($cat_link) . '" 
                 class="px-3 py-1 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-[var(--button-color-red)] hover:text-white transition">';
					echo esc_html($cat->name);
					echo '</a>';
				}
				echo '</div>';
				echo '</div>';
			}
			?>
		</div>

	</div>

	<div class="w-full flex-1 mx-auto px-2 md:px-8 bg-black py-6 md:pt-0  md:pb-10">
		<div class=" flex flex-col gap-6 summary entry-summary   md:sticky md:top-24 md:self-start md:h-fit">
			<?php
			/**
			 * Hook: woocommerce_single_product_summary.
			 *
			 * @hooked woocommerce_template_single_title - 5
			 * @hooked woocommerce_template_single_rating - 10
			 * @hooked woocommerce_template_single_price - 10
			 * @hooked woocommerce_template_single_excerpt - 20
			 * @hooked woocommerce_template_single_add_to_cart - 30
			 * @hooked woocommerce_template_single_meta - 40
			 * @hooked woocommerce_template_single_sharing - 50
			 * @hooked WC_Structured_Data::generate_product_data() - 60
			 */
			// do_action('woocommerce_single_product_summary');
			?>
			<div class="bg-[#1c1c1b] p-4 md:p-6 rounded-[8px] flex flex-col gap-5 border border-[#363636]">
				<div class="flex gap-2 flex-wrap">
					<?php
					$product = wc_get_product();
					$categories_ids = $product->get_category_ids();

					foreach ($categories_ids as $cat_id) {
						$term = get_term($cat_id);
						echo '<span class="px-3 py-1 rounded-full border border-cyan-400 text-cyan-400 bg-cyan-400/10 text-sm">
							' . esc_html($term->name) . '
							</span>
					';
					}
					?>
				</div>
				<span class="text-xl font-bold">
					<?php woocommerce_template_single_title(); ?>
				</span>

				<?php woocommerce_template_single_rating(); ?>

				<div>
					<div class="flex gap-15 mb-5 items-center">
						<span><?php echo (get_locale() === 'vi') ? 'Giá' : 'Price'; ?>: </span>
						<div class="text-xl text-[var(--text-color-red)] font-bold">
							<?php woocommerce_template_single_price(); ?>
						</div>
					</div>
					<?php woocommerce_template_single_add_to_cart(); ?>
				</div>

			</div>
			<div class="text-[#cecdc3] overflow-y-auto custom-scroll max-h-[300px]">
				<?php echo wp_kses_post(woocommerce_template_single_excerpt()); ?>
			</div>
		</div>
	</div>

	<div class="custom-description-content bg-white text-[#000000] px-2 py-6 md:hidden">
		<h2 class="text-xl font-semibold mb-4"><?php ((get_locale() === 'vi') ? 'Mô tả' : 'Description') ?></h2>
		<hr class="border border-[#d9d9d9] my-4" />
		<div class="custom-ul relative">
			<div id="description-content-mobile" class=" max-h-80 overflow-hidden transition-all duration-300">
				<?php echo wpautop(wp_kses_post($full_description)); ?>
				<div id="fade-overlay-mobile" class="absolute bottom-[36px] left-0 w-full h-20 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
			</div>
			<button id="toggle-btn-mobile" class="text-blue-600 cursor-pointer mt-4"
				data-showmore="<?php echo (get_locale() === 'vi') ? 'Xem thêm' : 'Show more'; ?>"
				data-showless="<?php echo (get_locale() === 'vi') ? 'Thu gọn' : 'Show less'; ?>">
				<?php echo (get_locale() === 'vi') ? 'Xem thêm' : 'Show more'; ?>
			</button>
		</div>
	</div>
	<div class="md:hidden text-[#000000] px-2 ">
		<?php
		$args = array(
			'taxonomy'   => 'product_cat',
			'orderby'    => 'name',
			'order'      => 'ASC',
			'parent'     => '',
			'hide_empty' => false,
		);

		$product_categories = get_terms($args);

		if (! empty($product_categories) && ! is_wp_error($product_categories)) {
			echo '<div class="mt-4">';
			echo '<strong class="block mb-4">';
			echo (get_locale() === 'vi') ? 'Tất cả thể loại' : 'All Categories';
			echo '</strong>';
			echo '<div class="flex flex-wrap gap-2">';
			foreach ($product_categories as $cat) {
				if ($cat->slug === 'uncategorized') {
					continue;
				}
				$cat_link = add_query_arg('product_cat', $cat->slug, wc_get_page_permalink('shop'));
				echo '<a href="' . esc_url($cat_link) . '" 
                 class="px-3 py-1 rounded-lg border border-gray-300 bg-white text-gray-700 hover:bg-[var(--button-color-red)] hover:text-white transition">';
				echo esc_html($cat->name);
				echo '</a>';
			}
			echo '</div>';
			echo '</div>';
		}
		?>
	</div>
	<div class="custom-description-content bg-white text-[#000000] px-2 py-6 md:hidden">
		<h3 class="text-xl font-semibold "><?= (get_locale() === 'vi') ? 'Đánh giá sản phẩm' : 'Product reviews'; ?></h3>
		<?php
		comments_template();
		?>
	</div>
	<!-- Đoạn hiển thị thông tin tóm tắt -->
	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	// do_action('woocommerce_after_single_product_summary');

	?>
</div>

<div class="bg-[#f3f3f3] py-10">
	<div class="w-[95%] mx-auto text-black">
		<h2 class="text-xl font-semibold text-center pb-6">
			<?= (get_locale() === 'vi') ? 'Sản phẩm liên quan' : 'Related Products'; ?>
		</h2>

		<?php woocommerce_output_related_products(); ?>
	</div>
</div>


<?php do_action('woocommerce_after_single_product'); ?>