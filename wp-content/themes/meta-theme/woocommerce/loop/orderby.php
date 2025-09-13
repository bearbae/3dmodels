<?php

/**
 * Show options for ordering
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/orderby.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.7.0
 */

if (! defined('ABSPATH')) {
	exit;
}

$id_suffix = wp_unique_id();

$category_slug = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';

$args = [
	'post_type' => 'product',
	'posts_per_page' => -1,
];

if ($category_slug) {
	$args['tax_query'] = [
		[
			'taxonomy' => 'product_cat',
			'field' => 'slug',
			'terms' => $category_slug,
		],
	];
}

$query = new WP_Query($args);

$total_products = $query->found_posts;



?>

<!-- <div class="breadcrumb py-6 md:max-w-[1200px] md:m-auto">
	<?php woocommerce_breadcrumb(); ?>
</div> -->


<div class="hidden">
	<div class="mb-6">
		<span class="text-xl font-bold">
			<?php echo $category_slug ? ucfirst($category_slug) : 'All Products'; ?>
		</span>
		<span class="font-bold text-xl"><?php echo $total_products; ?></span>
		<span class="text-xl">product<?php echo $total_products > 1 ? 's' : ''; ?></span>
	</div>
	<div class="flex justify-between items-center mb-6">
		<div class="flex gap-3 items-center">

			<div class="flex gap-1 items-center">

				<a id="filter-toggle-mobile" class="py-[6px] px-4  border border-gray-500 rounded-sm cursor-pointer flex justify-center gap-2 items-center bg-[#36415388]">
					<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/filter.png" class="w-4 h-4" />
					Filter
				</a>
				<hr class=" border-gray-600">
				<div id="filter-sidebar-mobile" class="filter-sidebar flex flex-col gap-4 fixed top-0 -left-[70%] w-[70%] h-screen bg-[#1e2939] shadow-[2px_0_5px_rgba(0,0,0,0.3)] overflow-y-auto transition-[left] duration-300 ease-in-out z-[9999] p-5">
					<div class=" flex justify-between items-center border-b border-gray-600">
						<span class="text-2xl font-bold pb-6">Filter</span>
						<button id="filter-close-mobile" class="filter-close bg-none text-xl cursor-pointer p-2 rounded-full">x</button>
					</div>

					<div>
						<span class="text-xl font-bold">Product Catalog</span>
						<?php
						$product_categories = get_terms(array(
							'taxonomy' => 'product_cat',
							'hide_empty' => true,
						));

						if (! empty($product_categories) && ! is_wp_error($product_categories)) {
							echo '<ul class="product-categories-list mt-2">';
							echo '<li class="mb-2">
							<a href="' . esc_url(wc_get_page_permalink('shop')) . '" class="text-[#7d84a5] hover:underline hover:text-white">
							All Products
							</a>
						</li>';

							foreach ($product_categories as $category) {
								// $cat_link = get_term_link($category);
								$cat_link = add_query_arg('product_cat', $category->slug, wc_get_page_permalink('shop'));
								echo '<li class="mb-2">';
								echo '<a href="' . esc_url($cat_link) . '" class="text-[#7d84a5] hover:underline hover:text-white">';
								echo esc_html($category->name);
								echo '</a>';
								echo '</li>';
							}
							echo '</ul>';
						} else {
							echo '<p>No categories found.</p>';
						}
						?>
					</div>

					<hr class=" border-gray-600">
					<div class="flex flex-col gap-4">
						<span class="font-bold">Price Range</span>
						<form method="get" action="<?php echo esc_url(wc_get_page_permalink('shop')); ?>" class=" space-y-2 flex flex-col gap-2">
							<div class="flex items-center gap-4 justify-between">
								<input name="min_price" placeholder="Min" class=" focus:outline-none focus:border-[#416582]  text-center w-20 p-1 rounded border border-[#505d72] text-white" min="0" value="<?php echo isset($_GET['min_price']) ? esc_attr($_GET['min_price']) : ''; ?>">
								<span>-</span>
								<input name="max_price" placeholder="Max" class=" focus:outline-none focus:border-[#416582] text-center w-20 p-1 rounded border border-[#505d72] text-white" min="0" value="<?php echo isset($_GET['max_price']) ? esc_attr($_GET['max_price']) : ''; ?>">
							</div>
							<button type="submit" class="cursor-pointer px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
								Apply
							</button>
						</form>
					</div>

				</div>

				<div id="filter-overlay-mobile" class="filter-overlay filter-overlay fixed top-0 left-0 w-[100vw] h-[100vh] bg-black/40 opacity-0 pointer-events-none z-[100] transition-opacity duration-300 ease"></div>
			</div>
		</div>
		<div class="custom-orderby relative inline-block w-[160px]">
			<div id="orderby-display" class="py-[6px] px-3 border border-gray-500 rounded-sm cursor-pointer bg-[#36415388] flex justify-between items-center">
				<span id="orderby-selected">All</span>
				<svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
				</svg>
			</div>

			<div id="orderby-options" class="absolute left-0 top-[34px] right-0 mt-1 bg-[#364153bf] border border-gray-600 rounded-sm  hidden z-10">
				<div class="orderby-option px-3 py-2 cursor-pointer hover:bg-[#364153ef]" data-value="menu_order">All</div>
				<div class="orderby-option px-3 py-2  cursor-pointer hover:bg-[#364153ef]" data-value="popularity">Popularity</div>
				<div class="orderby-option px-3 py-2  cursor-pointer hover:bg-[#364153ef]" data-value="rating">Average rating</div>
				<div class="orderby-option px-3 py-2  cursor-pointer hover:bg-[#364153ef]" data-value="date">Latest</div>
				<div class="orderby-option px-3 py-2  cursor-pointer hover:bg-[#364153ef]" data-value="price">Price: Low to high</div>
				<div class="orderby-option px-3 py-2  cursor-pointer hover:bg-[#364153ef]" data-value="price-desc">Price: High to low</div>
			</div>
		</div>
	</div>
</div>