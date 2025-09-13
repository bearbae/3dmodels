<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
  <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.png" type="image/x-icon">
  <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/assets/images/favicon.png" type="image/x-icon">
  <meta property="og:title" content="<?php the_title(); ?>">
  <meta property="og:description" content="<?php bloginfo('description'); ?>">
  <meta property="og:image" content="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png">
  <meta property="og:url" content="<?php the_permalink(); ?>">
  <meta property="og:type" content="website">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body class="m-0 p-0 " <?php body_class(); ?>>
  <header id="site-header" class="py-[10px] w-full   top-0 z-50 <?php echo is_product() ? 'bg-[#232323] backdrop-blur-md border-b border-gray-700/50' : 'bg-transparent fixed'; ?>">
    <div class="hidden container md:flex justify-between items-center <?php echo (is_shop() || is_product()) ? 'max-w-[95%] ' : 'max-w-[1200px]'; ?>  m-auto  py-[10px]">
      <div>
        <a class="flex gap-2.5 items-center font-bold !no-underline" href="<?php echo home_url(); ?>">
          <img loading="lazy" class="w-[35px] h-[40px]" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo">
          <div class="flex flex-col ">
            <span class="text-lg">METAFORCE</span>
            <div class="text-blue-400 !text-[9px] w-full text-center font-bold">BUILD YOUR WORLD</div>
          </div>
        </a>
      </div>
      <nav class="main-nav ">
        <?php
        wp_nav_menu([
          'theme_location' => 'main-menu',
          'menu_class'     => 'nav-menu',
          'container'      => false
        ]);
        ?>
      </nav>
      <div class="flex justify-center gap-4 items-center">
        <div class="relative group ">
          <div>
            <img loading="lazy" class="w-6 h-6 object-cover cursor-pointer"
              src="<?php echo get_template_directory_uri(); ?>/assets/icons/language.png" />
          </div>
          <div class="absolute left-0 top-6 w-[40px] h-5 bg-transparent"></div>
          <div class="absolute w-[180px] h-auto p-4 left-0 text-black hidden group-hover:block mt-4  bg-white shadow-lg rounded-md z-100">
            <?php
            wp_nav_menu([
              'theme_location' => 'switch-language',
              'menu_class'     => 'menu-language',
              'container'      => false
            ]);
            ?>
          </div>
        </div>
        <div class="header-icon flex justify-center items-center gap-8">
          <div class="relative  px-6 py-2 bg-[var(--button-color-red)] border border-white text-white rounded-3xl font-bold cursor-pointer group">
            <div class="relative z-20 ">
              <span class="group-hover:text-[var(--text-color-red)] group-hover:px-3">
                <?php
                wp_nav_menu([
                  'theme_location' => 'header-item-contact',
                  'menu_class'     => 'item-contact',
                  'container'      => false
                ]);
                ?>
              </span>
            </div>
            <span class="absolute inset-0 bg-white left-0 top-0 w-0 group-hover:w-full transition-all duration-300 ease-out rounded-3xl z-10"></span>
          </div>
        </div>


        <!-- <div class="flex justify-center items-center gap-5">
          <div id="mini-cart-tonggle" class="cursor-pointer relative flex justify-center gap-2 group">
            <img class="w-6 h-6" src="<?php echo get_template_directory_uri(); ?>/assets/icons/cart.png" alt="Cart Icon">
            <?php if (WC()->cart->get_cart_contents_count() > 0) : ?>
              <span class="cart-count absolute w-4 h-4 text-[12px] font-bold items-center flex justify-center top-[-8px] right-[-10px] p-1 rounded-full text-white bg-red-600">
                <?php echo WC()->cart->get_cart_contents_count(); ?>
              </span>
            <?php endif; ?>

            <div class="absolute top-full right-0 w-[50px] h-[15px] bg-transparent"></div>
            <div class="absolute w-[420px] h-auto rounded-xl p-4 top-10 right-0 z-150 bg-[#1e2939] shadow-[2px_0_5px_rgba(0,0,0,0.3)] overflow-y-auto duration-300 ease-in-out flex flex-col gap-4 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-opacity">
              <span class="text-xl font-bold px-4">
                Cart
              </span>
              <div class="mini-cart-content p-4">
                <?php woocommerce_mini_cart(); ?>
              </div>
            </div>
          </div>
          <div class="cursor-pointer">
            <img class="w-6 h-6" src="<?php echo get_template_directory_uri(); ?>/assets/icons/user-icon.png" alt="user Icon">
          </div>
        </div> -->
      </div>
    </div>

    <!-- mobile -->
    <div class="md:hidden flex justify-between items-center w-[95%] m-auto pt-[10px]  ">
      <div id="menu-tonggle">
        <img loading="lazy" src='<?php echo get_template_directory_uri(); ?>/assets/icons/menu.png' class="w-6 h-6" />
      </div>
      <div>
        <a class="flex gap-1 items-center  font-bold !no-underline" href="<?php echo home_url(); ?>">
          <img loading="lazy" class="w-[30px] h-[35px]" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo">
          <span>METAFORCE</span>
        </a>
      </div>
      <div id="menu-sidebar" class="menu-sidebar fixed top-0 -left-[80%] w-[80%] h-screen bg-black/80 transition-[left] duration-300 ease-in-out  overflow-y-auto z-[200]">
        <div class="flex flex-col justify-between h-full">
          <div>
            <div class=" flex justify-between items-center p-4">
              <span class="text-2xl font-bold">METAFORCE</span>
              <button id="menu-close" class="filter-close bg-none text-xl cursor-pointer p-2 rounded-full">x</button>
            </div>
            <div class="border-t-[1px] border-gray-600"></div>
            <div class="p-4">
              <nav class="main-nav-mobile">
                <?php
                wp_nav_menu([
                  'theme_location' => 'main-menu',
                  'menu_class'     => 'nav-menu',
                  'container'      => false
                ]);
                ?>
              </nav>
            </div>
          </div>
          <div>
            <?php
            $footer_page_id = pll_get_post(614);
            $contact = get_field('contact', $footer_page_id);
            $address = $contact['address'];
            $mail = $contact['mail'];
            $phone = $contact['phone'];
            ?>
            <div class="border-t-[1px] border-gray-600"></div>
            <div class="p-4 flex flex-col gap-4">
              <span class="text-sm font-bold">
                <?php
                if (get_locale() === 'vi') {
                  echo 'BẠN CẦN HỖ TRỢ?';
                } else {
                  echo 'YOU NEED SUPPORT?';
                }
                ?></span>
              <div>
                <img loading="lazy" class="w-4 h-4 inline-block mr-2" src="<?php echo get_template_directory_uri(); ?>/assets/icons/phone-white.png" alt="Phone Icon">
                <a href="tel:<?php echo esc_html($phone); ?>" class="underline group-hover:text-[#ba1f19]">
                  <?php echo esc_html($phone); ?>
                </a>
              </div>
              <div>
                <img loading="lazy" class="w-4 h-4 inline-block mr-2" src="<?php echo get_template_directory_uri(); ?>/assets/icons/mail-white.png" alt="Email Icon">
                <a href="mailto:<?php echo esc_html($mail); ?>" class="underline hover:text-[#ba1f19]">
                  <?php echo esc_html($mail); ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="menu-overlay" class="menu-overlay fixed top-0 left-0 w-[100vw] h-[100vh] bg-black/40 opacity-0 pointer-events-none z-[98] transition-opacity duration-300 ease"></div>
    </div>
  </header>
  <div id="loading-overlay" class="fixed top-0 left-0 w-full h-full z-[999] hidden items-center justify-center  bg-black/40 ">
    <div class="spinner"></div>
  </div>