<?php

/**
 * Product Loop Start
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/loop-start.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     3.3.0
 */

if (! defined('ABSPATH')) {
	exit;
}
$id_suffix = wp_unique_id();

$category_slug = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';

$args = [
	'post_type' => 'product',
	'posts_per_page' => 12,
	'paged'          => 1,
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
<?php

$title = get_field('title', 516);
$text_search = get_field('text_search', 516);
?>
<div class="relative flex justify-center items-center flex-col gap-8 w-full h-[500px] bg-cover bg-center pt-28" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg-shop.jpg');">
	<div class="absolute inset-0 top-0 left-0 bg-black/60 z-0"></div>
	<div class="z-10 w-[95%] mx-auto flex justify-center items-center">
		<h3 class="text-4xl md:text-5xl font-bold "><?php echo wpautop(wp_kses_post(($title))) ?></h3>
	</div>
	<div class="z-2 text-black w-[95%] mx-auto">
		<form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"
			class="flex items-center w-full  mx-auto bg-white rounded-full overflow-hidden shadow-lg">
			<input type="search" name="s"
				class="flex-1 px-6 py-3 text-gray-700 placeholder-gray-400 focus:outline-none"
				placeholder="<?php echo esc_html__($text_search) ?>"
				value="<?php echo get_search_query(); ?>" />

			<input type="hidden" name="post_type" value="product" />

			<button type="submit" class="px-5 py-3 mr-4 bg-white hover:bg-gray-100 cursor-pointer">
				<img class="w-4 h-4" src="<?php echo get_template_directory_uri(); ?>/assets/icons/search.png" />
			</button>
		</form>
	</div>
	<div class="z-10 w-[85%] md:w-[95%] mx-auto ">
		<!-- <div class="mb-12 grid grid-cols-1 md:grid-cols-4 gap-4"> -->
		<div class="relative flex justify-start items-center">
			<button id="prevBtn" class="absolute left-[-35px] md:left-[-45px] md:top-1/2 md:-translate-y-1/2  p-2 rounded-full z-20">
				<img class="w-5 h-5" src="<?php echo get_template_directory_uri(); ?>/assets/icons/left-arrow.png" />
			</button>
			<div id="categoryWrapper" class="flex gap-4 overflow-x-auto scroll-smooth no-scrollbar">
				<?php
				$current_cat = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';

				$product_categories = get_terms(array(
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'orderby'    => 'term_id',
					'order'      => 'ASC',
					'parent'     => '',
				));
				$child_categories = array_filter($product_categories, function ($cat) {
					return $cat->parent != 0 && $cat->slug !== 'uncategorized';
				});

				// Thêm nút All Products
				$all_products = (object)[
					'slug' => '',
					'name' => (get_locale() === 'vi') ? 'Tất cả sản phẩm' : 'All Products'
				];
				array_unshift($product_categories, $all_products);

				if (!empty($child_categories) && !is_wp_error($child_categories)) {
					foreach ($child_categories as $category) {
						$cat_link = $category->slug
							? add_query_arg('product_cat', $category->slug, wc_get_page_permalink('shop'))
							: wc_get_page_permalink('shop');

						// Thêm class active
						$active_class = ($current_cat === $category->slug)
							? 'bg-[var(--button-color-red)] text-white border-white'
							: 'bg-white text-[var(--text-color-red)] border-[var(--button-color-red)]';

						echo '<a href="' . esc_url($cat_link) . '">';
						echo '<div class="whitespace-nowrap text-center px-4 py-2 rounded-3xl border-2 hover:border-white hover:bg-[var(--button-color-red)] cursor-pointer hover:text-white ' . $active_class . '">';
						echo esc_html($category->name);
						echo '</div>';
						echo '</a>';
					}
				} else {
					echo '<div class="flex justify-center items-center">
            				<p class="mt-2">No categories found.</p>
        				</div>';
				}
				?>
			</div>
			<button id="nextBtn" class="absolute right-[-35px] md:right-[-45px] md:top-1/2 md:-translate-y-1/2  p-2 rounded-full z-20">
				<img class="w-5 h-5" src="<?php echo get_template_directory_uri(); ?>/assets/icons/right-arrow.png" />
			</button>
		</div>
	</div>
</div>
<div class="w-full bg-[#f3f3f3] text-black">
	<div class="w-[95%] mx-auto">
		<div class="flex-1">
			<div class="relative flex justify-start items-center">
				<button id="prevBtn-2" class=" absolute md:left-[-45px] md:top-1/4 md:-translate-y-1/2  p-2 rounded-full z-20">
					<img class="w-5 h-5" src="<?php echo get_template_directory_uri(); ?>/assets/icons/left-arrow.png" />
				</button>
				<div id="categoryWrapper-2" class="flex gap-4 my-6 border-b border-[#505050] overflow-x-auto scroll-smooth no-scrollbar">
					<?php
					$current_cat = isset($_GET['product_cat']) ? sanitize_text_field($_GET['product_cat']) : '';

					$product_categories = get_terms(array(
						'taxonomy'   => 'product_cat',
						'hide_empty' => true,
						'orderby'    => 'term_id',
						'order'      => 'ASC',
						'parent'     => 0
					));

					// Thêm nút All Products
					$all_products = (object)[
						'slug' => '',
						'name' => (get_locale() === 'vi') ? 'Tất cả sản phẩm' : 'All Products'
					];
					array_unshift($product_categories, $all_products);

					if (!empty($product_categories) && !is_wp_error($product_categories)) {
						foreach ($product_categories as $category) {
							$cat_link = $category->slug
								? add_query_arg('product_cat', $category->slug, wc_get_page_permalink('shop'))
								: wc_get_page_permalink('shop');

							// Thêm class active
							$active_class = ($current_cat === $category->slug)
								? 'text-xl text-[var(--text-color-red)] font-bold  border-b-2 border-red-700'
								: 'text-xl text-[#655454]';

							echo '<a href="' . esc_url($cat_link) . '">';
							echo '<div class="whitespace-nowrap text-center px-4 py-2 cursor-pointer hover:border-b-2 hover:border-red-700 ' . $active_class . '">';
							echo esc_html($category->name);
							echo '</div>';
							echo '</a>';
						}
					} else {
						echo '<div class="flex justify-center items-center">
            				<p class="mt-2">No categories found.</p>
        				</div>';
					}
					?>
				</div>
				<button id="nextBtn-2" class=" absolute md:right-[-45px] md:top-1/4 md:-translate-y-1/2  p-2 rounded-full z-20">
					<img class="w-5 h-5" src="<?php echo get_template_directory_uri(); ?>/assets/icons/right-arrow.png" />
				</button>
			</div>
			<ul class=" products columns-<?php echo esc_attr(wc_get_loop_prop('columns')); ?>">