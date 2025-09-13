<?php
/*
Template Name: Home Page
*/
?>

<?php get_header(); ?>
<div class="w-full home">
    <!-- start introduce -->
    <div class=" flex flex-col  relative shadow-2xl">
        <!-- <div class="group relative"> -->
        <div class="relative">
            <div class="relative h-[750px]  w-full  bg-[#22232f]">
                <?php
                $block = get_field('slide');
                $title = $block['title'];
                $text = $block['content'];
                $button = $block['button'];
                $video_url = "https://www.youtube.com/embed/QwszX3r3KiM";
                ?>
                <div class="mbYTP_wrapper absolute top-0 left-0 w-full h-full overflow-hidden z-0">
                    <div class="video-poster absolute top-0 left-0 w-full h-full bg-black"></div>
                    <iframe id="yt-video"
                        class="playerBox absolute top-0 left-0 w-full h-full transform md:scale-150 scale-[380%] object-cover"
                        src="<?php echo $video_url; ?>?autoplay=1&mute=1&loop=1&controls=0&showinfo=0&rel=0&playlist=QwszX3r3KiM&modestbranding=1&iv_load_policy=3"
                        style="pointer-events:none"
                        frameborder="0"
                        allow="autoplay; fullscreen"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="absolute top-0 left-0 w-full h-full bg-black opacity-60 z-2"></div>
                <div class="relative z-20 max-w-[1200px] m-auto flex justify-center flex-col items-center gap-4 pt-10 w-[95%] h-full text-white text-center">
                    <div class="overflow-hidden w-[80%] mb-6 leading-[45px]">
                        <div class="text-6xl font-bold whitespace-nowrap text-slide ">
                            <?php echo wpautop(wp_kses_post($title)); ?>
                        </div>
                    </div>
                    <div class="md:w-[70%] md:mx-auto">
                        <div class="text-lg mb-4"><?php echo wpautop(wp_kses_post($text)); ?></div>
                    </div>
                    <div class="flex gap-10 md:justify-start  justify-center items-center w-full md:ml-12">
                        <div class="circle-wrapper">
                            <img class="w-10 h-10" src="<?php echo get_template_directory_uri(); ?>/assets/icons/icon-flickey.png" loading="lazy" />
                        </div>
                        <div class="flex justify-center items-center mt-2">
                            <a href="<?php echo esc_url($button['url']); ?>" target="_blank"
                                class="relative overflow-hidden px-4 py-3 md:px-6 md:py-3 bg-[var(--button-color-red)] text-white rounded-3xl font-bold cursor-pointer group">

                                <div class="flex gap-3 justify-center items-center relative z-20">
                                    <span class="group-hover:text-[var(--text-color-red)]"><?php echo esc_html($button['title']); ?></span>
                                    <img loading="lazy" class="w-[18px] h-[18px] transition-all duration-300 group-hover:hidden"
                                        src="<?php echo get_template_directory_uri(); ?>/assets/icons/plane-icon-white.png" />
                                    <img loading="lazy" class="w-[18px] h-[18px] transition-all duration-300 hidden group-hover:block"
                                        src="<?php echo get_template_directory_uri(); ?>/assets/icons/plane-icon.png" />
                                </div>
                                <span class="absolute inset-0 bg-white left-0 top-0 w-0 group-hover:w-full transition-all duration-300 ease-out rounded-3xl z-10"></span>
                            </a>
                        </div>
                    </div>
                </div>
                <div id="particles-js" class="absolute w-full h-full top-0 left-0 z-10 bg-black/20"></div>
            </div>
        </div>
    </div>
    <!-- end introduce -->



    <!-- Start Partner -->
    <?php
    $args = array(
        'post_type'      => 'partners',
        'posts_per_page' => -1,
        'order'          => 'ASC'
    );
    $partners = new WP_Query($args);
    $repeat_count = 8;
    ?>
    <div class="overflow-hidden  w-full py-4 bg-white">
        <div class="flex gap-8 animate-slide">
            <?php if ($partners->have_posts()) : ?>
                <?php
                $partner_logos = [];
                while ($partners->have_posts()) : $partners->the_post();
                    $logo = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                    if ($logo) {
                        $partner_logos[] = [
                            'url' => $logo,
                        ];
                    }
                endwhile;
                wp_reset_postdata();
                for ($i = 0; $i < $repeat_count; $i++) :
                    foreach ($partner_logos as $partner) :
                ?>
                        <div class="w-40 h-20 flex items-center justify-center">
                            <img loading="lazy" class="w-full max-h-[50%] object-contain" src="<?php echo esc_url($partner['url']); ?>">
                        </div>
            <?php
                    endforeach;
                endfor;
            endif;
            ?>
        </div>
    </div>
    <!-- End Partner -->


    <!-- start introduce  -->
    <div class="bg-[#232323] w-full">
        <div class="w-[95%] h-auto md:max-w-[1200px] m-auto py-10 md:py-20 flex flex-col justify-start items-center md:gap-6 gap-6">
            <?php
            $box = get_field("model_information");
            $title = $box['title'];
            $content = $box['content'];
            $elemental_1 = $box['elemental_1'];
            $elemental_2 = $box['elemental_2'];
            $elemental_3 = $box['elemental_3'];
            $elemental_4 = $box['elemental_4'];
            $button = $box['button'];

            ?>
            <div class="text-3xl md:text-3xl font-bold md:text-center text-start w-full" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title)) ?></div>
            <div class="flex gap-[2px]">
                <?php
                $raw = get_post_meta(get_the_ID(), 'typewriter_texts', true);
                $texts = array_map('trim', explode("\n", $raw));
                ?>
                <div id="typewriter" data-texts='<?php echo json_encode($texts); ?>' class="md:text-center  text-[var(--text-color-red)] text-2xl font-bold min-h-4"></div>
                <div class="text-white text-2xl font-bold animate-blink ">|</div>
            </div>
            <div class=" md:text-center text-start md:w-[90%] " data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($content)) ?></div>
            <div class="md:grid flex flex-wrap justify-between gap-8 md:grid-cols-4 w-full md:gap-y-6 md:gap-x-36 mt-[12px]">
                <?php foreach ([$elemental_1, $elemental_2, $elemental_3, $elemental_4] as $elemental) :
                    $title = $elemental['title'];
                    $image = $elemental['image'];
                ?>
                    <div class="flex flex-col items-center gap-5 " data-aos="fade-up" data-aos-duration="1200">
                        <div class="bg-white relative overflow-hidden p-5 w-30 h-30 md:w-40 md:h-40 rounded-xl flex justify-center items-center cursor-pointer group ">
                            <div class="absolute inset-0 bg-[#ba1f19] translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                            <img loading="lazy" class="relative w-full h-full object-contain imgModel" src="<?php echo $image['url']; ?>">
                        </div>
                        <span class="md:text-xl text-lg font-bold"><?php echo esc_html($title); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="md:mt-10 mt-6 cursor-pointer">
                <div class="flex justify-center items-center mt-2 ">
                    <a target="_blank" href=<?php echo esc_url($button['url']) ?>
                        class="no-underline relative overflow-hidden px-6 py-3 bg-[var(--button-color-red)] border border-white text-white rounded-3xl font-bold cursor-pointer group">

                        <div class="flex gap-3 justify-center items-center relative z-20">
                            <span class="group-hover:text-[var(--text-color-red)] group-hover:px-3"><?php echo esc_html($button['title']) ?></span>
                            <img loading="lazy" class="w-[18px] h-[18px] transition-all duration-300 group-hover:hidden"
                                src="<?php echo get_template_directory_uri(); ?>/assets/icons/plane-icon-white.png" />
                        </div>
                        <span class="absolute inset-0 bg-white left-0 top-0 w-0 group-hover:w-full transition-all duration-300 ease-out rounded-3xl z-10"></span>
                    </a>
                </div>


                <!-- <a class="relative overflow-hidden text-xs px-[50px] py-2 font-bold border border-white bg-[var(--button-color-red)] text-white rounded-2xl group">
                    <span class="relative z-20">Contact Us Now!</span>
                    <span class="absolute inset-0 bg-white left-0 top-0 w-0 group-hover:w-full transition-all duration-300 ease-out rounded-2xl z-10"></span>
                    <span class="absolute inset-0 flex justify-center items-center text-[var(--text-color-red)] opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20">LIBRARY</span>
                </a> -->
            </div>
        </div>
    </div>
    <!-- end introduce  -->

    <div class="hidden md:block bg-cover bg-center bg-no-repeat md:min-h-[800px] min-h-[600px]" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/ar-bg.jpeg');  background-attachment: fixed;">
    </div>



    <?php
    $service = get_field('service');
    $title_service = $service['title'];
    $content_service = $service['content'];
    ?>
    <div class="h-auto py-10 md:py-20 md:w-full  flex flex-col justify-center items-center bg-[#1c1c1c]">
        <div class="w-[95%]  m-auto md:max-w-[1200px] flex flex-col md:gap-10 gap-6">
            <div class="text-3xl font-bold text-start md:text-center" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title_service)) ?></div>
            <div class="text-gray-300 text-start md:text-center" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100"><?php echo wpautop(wp_kses_post($content_service)) ?></div>
            <?php
            $args = array(
                'post_type'      => 'service_post',
                'posts_per_page' => -1,
                'order'          => 'ASC'
            );
            $services = new WP_Query($args);
            ?>

            <div class="swiper mt-[12px] max-w-full" data-aos="zoom-in" data-aos-duration="1200">
                <div class="swiper-wrapper mb-8">
                    <?php if ($services->have_posts()) : ?>
                        <?php while ($services->have_posts()) : $services->the_post(); ?>
                            <div class="swiper-slide">
                                <div class="relative bg-white rounded-lg shadow p-2 h-full flex flex-col justify-between pb-10 overflow-hidden cursor-pointer group">
                                    <div class="absolute inset-0 bg-[#ba1f19] translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                                    <div class="relative h-full z-10 flex flex-col gap-2 justify-start items-center text-center">

                                        <?php if (has_post_thumbnail()) : ?>
                                            <img loading="lazy" class="w-full h-[200px] object-cover rounded-sm" src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" alt="<?php the_title(); ?>" />
                                        <?php endif; ?>

                                        <h3 class="font-bold text-lg text-black group-hover:text-white transition-colors duration-500">
                                            <?php the_title(); ?>
                                        </h3>

                                        <p class="text-gray-600 min-h-[152px] group-hover:text-gray-100 transition-colors duration-500 line-clamp-6 text-[17px]">
                                            <?php echo wp_trim_words(get_the_content(), 30); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    <?php endif; ?>
                </div>
                <div class="swiper-pagination mt-6"></div>
            </div>
        </div>
    </div>

    <!-- start platform  -->
    <?php
    $support_platform = get_field('support_platforms');
    $title = $support_platform['title'];
    $content = $support_platform['content'];
    $args = array(
        'post_type'      => 'platforms',
        'posts_per_page' => -1,
        'order'          => 'ASC'
    );
    $platforms = new WP_Query($args);

    ?>
    <div class="w-full py-10 md:py-20 bg-black">
        <div class="w-[95%] md:max-w-[1200px] m-auto flex flex-col justify-center items-center gap-6">
            <div class="w-full">
                <h3 class=" text-2xl md:text-3xl text-start md:text-center font-bold" data-aos="fade-up" data-aos-duration="1200"><?php echo esc_html__($title) ?></h3>
            </div>
            <div class="md:w-[80%] m-auto">
                <div class="text-start md:text-center text-gray-300" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($content)) ?></div>
            </div>
            <div class="flex flex-wrap gap-10 md:max-w-[1200px] m-auto justify-center">
                <?php if ($platforms->have_posts()) : ?>
                    <?php while ($platforms->have_posts()) : $platforms->the_post();
                        $logo = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        $link = get_field('link');
                        if (!$link) $link = '#';
                    ?>
                        <div class="w-40 h-20" data-aos="fade-up" data-aos-duration="1200">
                            <a href="<?php echo esc_url($link); ?>" target="_blank">
                                <img loading="lazy" class="w-full h-full object-contain" src="<?php echo esc_url($logo); ?>" alt="<?php the_title(); ?>">
                            </a>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata(); ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- end platform  -->


    <!-- start partner  -->
    <?php
    $partner_collab = get_field('partner_collab');
    $title_1 = $partner_collab['title_1'];
    $title_2 = $partner_collab['title_2'];
    $content = $partner_collab['content'];
    ?>
    <div class="py-10 md:py-20 bg-[#fbfafa]">
        <div class="md:max-w-[1200px] w-[95%] mx-auto flex flex-col gap-6 md:gap-8">
            <div class="flex flex-col gap-4 md:gap-1">
                <div class="text-[var(--text-color-red)] md:text-center text-start font-bold" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title_1)) ?></div>
                <h3 class="text-3xl text-black text-start md:text-center font-semibold" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title_2)) ?></h3>
            </div>
            <div class="text-black text-start md:text-center" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($content)) ?></div>

            <?php get_template_part('component/partner'); ?>
        </div>
    </div>
    <!-- end partner  -->

    <!-- start what our say -->
    <?php
    $title_evaluate = get_field('title_client_evaluate');
    $args = array(
        'post_type'      => 'rating_post',
        'posts_per_page' => -1,
        'order'          => 'ASC'
    );
    $ratings = new WP_Query($args);
    ?>
    <div class="bg-[#1c1c1c] py-10 md:py-20">
        <div class="md:max-w-[1200px] w-[95%] mx-auto text-center">
            <h2 class="text-3xl font-bold text-white mb-6" data-aos="zoom-in" data-aos-duration="1200">
                <?php echo esc_html($title_evaluate) ?>
            </h2>
            <div class="swiper " data-aos="fade-up" data-aos-duration="1200">
                <div class="swiper-wrapper mb-8">
                    <?php if ($ratings->have_posts()) : ?>
                        <?php while ($ratings->have_posts()) : $ratings->the_post();
                            $position = get_field('position');
                            $rating   = get_field('star');
                        ?>
                            <div class="swiper-slide">
                                <div class="relative bg-white rounded-lg shadow p-6 h-full flex flex-col justify-between pb-16 overflow-hidden cursor-pointer  group">
                                    <div class="absolute inset-0 bg-[#ba1f19] translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                                    <div class="relative z-10 flex flex-col gap-2 justify-start items-center text-center">
                                        <h3 class="font-bold text-lg text-black group-hover:text-white transition-colors duration-500">
                                            <?php the_title(); ?>
                                        </h3>
                                        <p class="text-gray-500 text-sm mb-2 group-hover:text-gray-200 transition-colors duration-500">
                                            <?php echo esc_html($position) ?>
                                        </p>
                                        <div class="flex mb-3">
                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                <?php if ($i <= floor($rating)): ?>
                                                    <img loading="lazy" class="w-4 h-4" src="<?php echo get_template_directory_uri(); ?>/assets/icons/star.png">
                                                <?php else: ?>
                                                    <img loading="lazy" class="w-4 h-4" src="<?php echo get_template_directory_uri(); ?>/assets/icons/star-empty.png">
                                                <?php endif; ?>
                                            <?php endfor; ?>
                                        </div>

                                        <p class="text-gray-600 min-h-[240px] group-hover:text-gray-100 transition-colors duration-500 line-clamp-9">
                                            <?php echo  get_the_content(); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile;
                        wp_reset_postdata(); ?>
                    <?php endif; ?>
                </div>
                <div class="swiper-pagination mt-6 "></div>
            </div>
        </div>
    </div>
    <!-- end what our say  -->



    <!-- start contact  -->

    <?php wc_get_template_part('/component/contact') ?>

    <!-- end contact  -->

</div>


<?php get_footer(); ?>