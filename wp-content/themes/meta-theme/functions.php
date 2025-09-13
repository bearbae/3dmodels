<?php
// setup menu
function meta_theme_setup()
{
  register_nav_menus([
    'main-menu' => __('Main Menu', 'meta-theme'),
    'footer-menu-page' => __('Footer Menu Page', 'meta-theme'),
    'footer-menu-service' => __('Footer Menu Service', 'meta-theme'),
    'header-item-contact' => __('Header Item Contact', 'meta-theme'),
    'switch-language' => __('Switch Language', 'meta-theme'),
  ]);
}
add_action('after_setup_theme', 'meta_theme_setup');



// hỗ trợ của wooCommerce
function mytheme_add_woocommerce_support()
{
  add_theme_support('woocommerce');
  add_theme_support('woocommerce-blocks');
}
add_action('after_setup_theme', 'mytheme_add_woocommerce_support');




// Add Css Style.css và tailwind
function meta_theme_enqueue_styles()
{
  wp_enqueue_style('meta-theme-style', get_stylesheet_uri());

  wp_enqueue_style('tailwind-output', get_template_directory_uri() . '/src/output.css');
}
add_action('wp_enqueue_scripts', 'meta_theme_enqueue_styles');



// add css
function enqueue_custom_styles()
{
  wp_enqueue_script('jquery');
  wp_enqueue_style('footer-style', get_template_directory_uri() . '/assets/css/footer.css');

  wp_enqueue_style('content-single-product', get_template_directory_uri() . '/assets/css/content-single-product.css');
  wp_enqueue_style('content-product-cart', get_template_directory_uri() . '/assets/css/content-product-cart.css');
  // wp_enqueue_style('content-checkout', get_template_directory_uri() . '/assets/css/content-checkout.css');
  wp_enqueue_style('content-shop', get_template_directory_uri() . '/assets/css/content-shop.css');
  wp_enqueue_script('custom-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), null, true);

  // wp_enqueue_script('custom-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), null, true);
  // wp_localize_script('custom-js', 'my_cart_params', [
  //   'checkout_url' => esc_url(wc_get_checkout_url()),
  // ]);
  wp_localize_script('custom-js', 'my_cart_params', [
    'ajax_url'      => admin_url('admin-ajax.php'),
    'checkout_url'  => esc_url(wc_get_checkout_url()),
  ]);


  // theem file load-more-product
  wp_enqueue_script(
    'load-more-products',
    get_stylesheet_directory_uri() . '/assets/js/load-more-products.js',
    ['jquery'],
    '1.0',
    true
  );

  wp_localize_script('load-more-products', 'woocommerce_params', [
    'ajax_url' => admin_url('admin-ajax.php'),
    'per_page' => wc_get_loop_prop('per_page'),
    'total'    => wc_get_loop_prop('total'),
  ]);
}
add_action('wp_enqueue_scripts', 'enqueue_custom_styles');


// thêm slick slider
function enqueue_slick_slider_assets()
{
  wp_enqueue_style('slick-css', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css');
  wp_enqueue_script('slick-js', 'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js', ['jquery'], null, true);

  wp_enqueue_script(
    'particles-js',
    'https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js',
    array(),
    null,
    true
  );
}
add_action('wp_enqueue_scripts', 'enqueue_slick_slider_assets');


// Chỉnh sửa vị trí xuất hiện các thẻ 
add_action('after_setup_theme', function () {
  remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30);

  add_action('woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 15);



  remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

  remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);

  // page-shop
  remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
  remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);

  remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);
  // add_action('woocommerce_after_shop_loop_item_title', 'custom_loop_rating_with_placeholder', 5);

  function custom_loop_rating_with_placeholder()
  {
    global $product;

    if ($product->get_rating_count() > 0) {
      woocommerce_template_loop_rating();
    } else {
      echo '<div class="star-rating-placeholder min-h-5"></div>';
    }
  }

  // add_action('woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
});


// xóa hiển thị stock
add_filter('woocommerce_get_stock_html', '__return_empty_string');


// tat block editor
// add_filter('use_block_editor_for_post', '__return_false');

// chia trang shop thanh 3 cột
add_filter('loop_shop_columns', function () {
  return 4;
});
// Thay đổi số sản phẩm trên 1 trang shop
add_filter('loop_shop_per_page', function ($cols) {
  return 12;
}, 20);

remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);

add_action('woocommerce_after_shop_loop', function () {
  $total    = wc_get_loop_prop('total');
  $per_page = wc_get_loop_prop('per_page');

  if ($total > $per_page) {
    echo '<div class="flex justify-center items-center bg-[#f3f3f3] pb-8 ">
            <button id="load-more" class="px-4 py-2 bg-[var(--button-color-red)] rounded-xl hover:bg-[#ba1f19d1] cursor-pointer">'
      . ((get_locale() === 'vi') ? 'Xem thêm' : 'Load more') .
      '</button>
          </div>';
  }
});


// load thêm sản phẩm
add_action('wp_ajax_load_more_products', 'load_more_products');
add_action('wp_ajax_nopriv_load_more_products', 'load_more_products');

function load_more_products()
{
  $paged = (int) $_POST['page'];

  // $args = array(
  //   'post_type' => 'product',
  //   'posts_per_page' => 12,
  //   'paged' => $paged,
  //   'orderby'        => 'date',
  //   'order'          => 'DESC'
  // );

  $args = wc()->query->get_catalog_ordering_args();
  $args = array_merge(
    array(
      'post_type'      => 'product',
      'posts_per_page' => 12,
      'paged'          => $paged,
    ),
    $args
  );

  $query = new WP_Query($args);
  if ($query->have_posts()) {
    while ($query->have_posts()) {
      $query->the_post();
      wc_get_template_part('content', 'product');
    }
  }
  wp_die();
}



add_filter('woocommerce_show_page_title', '__return_false');

// Gỡ  notice trên trang giỏ hàng, checkout
remove_action('woocommerce_before_cart', 'woocommerce_output_all_notices', 10);
remove_action('woocommerce_before_checkout_form', 'woocommerce_output_all_notices', 10);
remove_action('woocommerce_before_checkout', 'woocommerce_output_all_notices', 10);


remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10);

add_action('woocommerce_before_shop_loop_item_title', 'my_custom_price_position', 10);
function my_custom_price_position()
{
  echo '<div class="w-full bg-[#f3f3f3] mb-4 rounded-[8px] thumnail-img">';
  woocommerce_template_loop_product_thumbnail();
  echo '</div>';
}

// slide sản phầm liên quan
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    [],
    '11'
  );
  wp_enqueue_script(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    [],
    '11',
    true
  );

  wp_enqueue_script(
    'related-swiper-init',
    get_stylesheet_directory_uri() . '/assets/js/related-swiper.js',
    ['swiper'],
    '1.0',
    true
  );
});


// related san pham
add_filter('woocommerce_output_related_products_args', function ($args) {
  $args['posts_per_page'] = 12;
  $args['columns'] = 4;
  return $args;
});


// Thêm nút xem giỏ hàng và thanh toán vào widget giỏ hàng
remove_all_actions('woocommerce_widget_shopping_cart_buttons');

add_action('woocommerce_widget_shopping_cart_buttons', function () {
  echo '<div class="flex justify-between gap-4 w-full mt-4 pr-2">';
  echo '<a href="' . esc_url(wc_get_cart_url()) . '" class="w-auto rounded-xl px-11 py-2 !bg-gray-700 text-white font-semibold hover:!bg-gray-500 ">View cart</a>';
  echo '<a href="' . esc_url(wc_get_checkout_url()) . '" class="w-auto rounded-xl px-11 py-2 !bg-sky-400 text-white font-semibold hover:!bg-sky-600 ">Checkout</a>';
  echo '</div>';
});




add_action('wp_enqueue_scripts', function () {
  if (class_exists('WooCommerce')) {
    wp_enqueue_script('wc-cart-fragments');
  }
});


add_filter('woocommerce_add_to_cart_fragments', function ($fragments) {
  ob_start();
  woocommerce_mini_cart();
  $fragments['div.widget_shopping_cart_content'] = ob_get_clean();
  return $fragments;
});



// Scroll to load post
add_action('wp_ajax_load_more_posts', 'my_load_more_posts');
add_action('wp_ajax_nopriv_load_more_posts', 'my_load_more_posts');

function my_load_more_posts()
{
  $paged = (isset($_POST['page'])) ? intval($_POST['page']) : 1;
  $tag_slug = isset($_GET['tag']) ? sanitize_text_field($_GET['tag']) : '';
  $args = array(
    'post_type'      => 'post',
    'posts_per_page' => 10,
    'paged'          => $paged,
  );
  if ($tag_slug) {
    $args['tag'] = $tag_slug;
  }

  $query = new WP_Query($args);

  if ($query->have_posts()) :
    while ($query->have_posts()) : $query->the_post();
      $background = get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>
      <a href="<?php the_permalink(); ?>">
        <div class="bg-[linear-gradient(to_bottom,var(--button-color-red)_0%,#232323_40%)] text-white p-3 rounded-2xl flex flex-col gap-4 shadow shadow-[#0f131a] group ">
          <div class="w-full h-[200px] relative">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) {
              echo '<div class="absolute top-2 left-2 flex flex-wrap gap-2 z-10">';
              foreach ($categories as $cat) {
                echo '<span class="inline-block px-2 py-1 rounded-lg bg-[var(--button-color-red)] text-white text-xs">' . esc_html($cat->name) . '</span>';
              }
              echo '</div>';
            }
            ?>
            <img class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:rotate-2 group-hover:translate-x-1 group-hover:-translate-y-1" src="<?php echo esc_url($background) ?>" />
          </div>
          <div class=" flex flex-col justify-center items-start ">
            <h3 class="text-lg font-bold mb-2 line-clamp-3 hover:text-gray-300 cursor-pointer"><?php the_title(); ?></h3>
            <p class="text-gray-300 "><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
          </div>
        </div>
      </a>

<?php endwhile;
  endif;
  wp_reset_postdata();
  wp_die();
}


// function my_enqueue_scripts()
// {
//   wp_enqueue_script('my-script', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), null, true);
//   wp_localize_script('my-script', 'ajax_object', array(
//     'ajax_url' => admin_url('admin-ajax.php')
//   ));
// }
// add_action('wp_enqueue_scripts', 'my_enqueue_scripts');

//  Tắt Gutenberg cho post type "post"

add_filter('use_block_editor_for_post', '__return_false', 10);

// thêm title trang 
add_theme_support('title-tag');


// tạo trang job
function create_job_post_type()
{
  register_post_type(
    'job',
    array(
      'labels' => array(
        'name' => __('Jobs'),
        'singular_name' => __('Job')
      ),
      'public' => true,
      'has_archive' => true,
      'menu_icon' => 'dashicons-businessman',
      'supports' => array('title', 'editor')
    )
  );
}
add_action('init', 'create_job_post_type');


// them partner

function create_partner_post_type()
{
  $labels = array(
    'name'               => __('Partners'),
    'singular_name'      => __('Partner'),
    'menu_name'          => __('Partners'),
    'name_admin_bar'     => __('Partner'),
    'add_new'            => __('Add New'),
    'add_new_item'       => __('Add New Partner'),
    'new_item'           => __('New Partner'),
    'edit_item'          => __('Edit Partner'),
    'view_item'          => __('View Partner'),
    'all_items'          => __('All Partners'),
    'search_items'       => __('Search Partners'),
    'not_found'          => __('No Partners found.'),
    'not_found_in_trash' => __('No Partners found in Trash.')
  );

  $args = array(
    'labels'             => $labels,
    'public'             => true,
    'publicly_queryable' => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'query_var'          => true,
    'rewrite'            => array('slug' => 'partners'),
    'capability_type'    => 'post',
    'has_archive'        => true,
    'hierarchical'       => false,
    'menu_position'      => 5,
    'menu_icon'          => 'dashicons-groups',
    'supports'           => array('title', 'editor', 'thumbnail')
  );

  register_post_type('partners', $args);
}
add_action('init', 'create_partner_post_type');


// TTheem service post

function create_service_post_type()
{
  $labels = array(
    'name'               => __('Service Posts'),
    'singular_name'      => __('Service Post'),
    'menu_name'          => __('Service Posts'),
    'name_admin_bar'     => __('Service Post'),
    'add_new'            => __('Add New'),
    'add_new_item'       => __('Add New Service Post'),
    'new_item'           => __('New Service Post'),
    'edit_item'          => __('Edit Service Post'),
    'view_item'          => __('View Service Post'),
    'all_items'          => __('All Service Posts'),
    'search_items'       => __('Search Service Posts'),
    'not_found'          => __('No Service Posts found.'),
    'not_found_in_trash' => __('No Service Posts found in Trash.')
  );

  $args = array(
    'labels'             => $labels,
    'public'             => true,
    'publicly_queryable' => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'query_var'          => true,
    'rewrite'            => array('slug' => 'service-posts'),
    'capability_type'    => 'post',
    'has_archive'        => true,
    'hierarchical'       => false,
    'menu_position'      => 6,
    'menu_icon'          => 'dashicons-hammer',
    'supports'           => array('title', 'editor', 'thumbnail')
  );

  register_post_type('service_post', $args);
}
add_action('init', 'create_service_post_type');


// thêm CPT rating post
function create_rating_post_type()
{
  $labels = array(
    'name'               => __('Rating Posts'),
    'singular_name'      => __('Rating Post'),
    'menu_name'          => __('Rating Posts'),
    'name_admin_bar'     => __('Rating Post'),
    'add_new'            => __('Add New'),
    'add_new_item'       => __('Add New Rating Post'),
    'new_item'           => __('New Rating Post'),
    'edit_item'          => __('Edit Rating Post'),
    'view_item'          => __('View Rating Post'),
    'all_items'          => __('All Rating Posts'),
    'search_items'       => __('Search Rating Posts'),
    'not_found'          => __('No Rating Posts found.'),
    'not_found_in_trash' => __('No Rating Posts found in Trash.')
  );

  $args = array(
    'labels'             => $labels,
    'public'             => true,
    'publicly_queryable' => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'query_var'          => true,
    'rewrite'            => array('slug' => 'rating-posts'),
    'capability_type'    => 'post',
    'has_archive'        => true,
    'hierarchical'       => false,
    'menu_position'      => 7,
    'menu_icon'          => 'dashicons-star-filled',
    'supports'           => array('title', 'editor', 'thumbnail')
  );

  register_post_type('rating_post', $args);
}
add_action('init', 'create_rating_post_type');

// tạo CPT platform

function create_platform_post_type()
{
  $labels = array(
    'name'               => __('Platforms'),
    'singular_name'      => __('Platform'),
    'menu_name'          => __('Platforms'),
    'add_new'            => __('Add New'),
    'add_new_item'       => __('Add New Platform'),
    'edit_item'          => __('Edit Platform'),
    'all_items'          => __('All Platforms')
  );

  $args = array(
    'labels'             => $labels,
    'public'             => true,
    'show_ui'            => true,
    'show_in_menu'       => true,
    'menu_icon'          => 'dashicons-admin-site',
    'supports'           => array('title', 'editor', 'thumbnail')
  );

  register_post_type('platforms', $args);
}
add_action('init', 'create_platform_post_type');



// đăng ký album photo
function create_photo_post_type()
{
  register_post_type(
    'photo_album',
    array(
      'labels' => array(
        'name' => __('Photos Album'),
        'singular_name' => __('Photo Album')
      ),
      'public' => true,
      'has_archive' => true,
      'menu_icon' => 'dashicons-format-image',
      'supports' => array('title', 'thumbnail'),
      'taxonomies' => array('photo_category')
    )
  );
}

// Đăng ký taxonomy riêng
function create_photo_taxonomy()
{
  register_taxonomy(
    'photo_category',
    'photo_album',
    array(
      'label' => __('Photo Categories'),
      'rewrite' => array('slug' => 'photo-category'),
      'hierarchical' => true,
    )
  );
}
add_action('init', 'create_photo_post_type');
add_action('init', 'create_photo_taxonomy');


// Chỉ tìm trong tiêu đề sản phẩm WooCommerce
function custom_search_by_title($search, $wp_query)
{
  global $wpdb;

  if (! is_admin() && $wp_query->is_search() && isset($_GET['post_type']) && $_GET['post_type'] === 'product') {
    $search_term = esc_sql($wp_query->query_vars['s']);
    if (! empty($search_term)) {
      $search = " AND {$wpdb->posts}.post_title LIKE '%{$search_term}%'";
    }
  }

  return $search;
}
add_filter('posts_search', 'custom_search_by_title', 10, 2);



function mytheme_enqueue_popup()
{
  // SweetAlert2
  wp_enqueue_script(
    'sweetalert2',
    'https://cdn.jsdelivr.net/npm/sweetalert2@11',
    [],
    null,
    true
  );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_popup');



add_filter('woocommerce_get_breadcrumb', function ($crumbs) {
  if (is_product() && ! empty($crumbs)) {
    array_shift($crumbs);
  }
  return $crumbs;
});


// lazyload ảnh
add_filter('wp_get_attachment_image_attributes', function ($attr) {
  $attr['loading'] = 'lazy';
  return $attr;
});


add_filter('woocommerce_get_breadcrumb', function ($crumbs) {
  foreach ($crumbs as &$crumb) {
    // $crumb[0] là text, $crumb[1] là URL
    $url = $crumb[1];
    if (strpos($url, '/product-category/') !== false) {
      // Lấy slug từ URL
      $slug = basename(untrailingslashit($url));
      $crumb[1] = add_query_arg('product_cat', $slug, wc_get_page_permalink('shop'));
    }
  }
  return $crumbs;
}, 10, 1);
