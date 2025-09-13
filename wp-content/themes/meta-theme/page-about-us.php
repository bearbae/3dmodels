<?php
/*
Template Name: About Us Page
*/
?>

<?php get_header(); ?>

<div class="w-full">
    <?php
    $about = get_field('about');
    $title = $about['title'];
    $box_1 = $about['box_1'];
    $box_2 = $about['box_2'];
    $title_box_1 = $box_1['title'];
    $content_box_1 = $box_1['content'];
    $mission = $box_1['mission'];
    $title_mission = $mission['title'];
    $content_mission = $mission['description'];
    $image_mission = $mission['image'];
    $vision = $box_1['vision'];
    $title_vision = $vision['title'];
    $content_vision = $vision['description'];
    $image_vision = $vision['image'];
    $title_box_2 = $box_2['title'];
    $content_box_2 = $box_2['content'];
    ?>
    <div class="relative w-full h-[250px] md:h-[700px] bg-cover bg-center flex justify-center items-center"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg-about.jpg');">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="w-full text-3xl md:text-5xl font-bold text-center z-2"><?php echo wpautop(wp_kses_post($title)) ?></div>
    </div>
    <div class=" bg-[#232323] pt-10 md:pt-20 flex flex-col gap-10 md:gap-20">
        <div class="max-w-[1200px] w-[95%] mx-auto flex flex-col gap-4">
            <div class="text-start md:text-center text-2xl font-bold">
                <?php echo wpautop(wp_kses_post($title_box_1)) ?>
            </div>
            <div class="text-start md:text-center">
                <?php echo wpautop(wp_kses_post($content_box_1)) ?>
            </div>
        </div>
        <div>
            <div class="grid grid-cols-1 md:grid-cols-2 ">
                <div class="grid-cols-1 h-[300px]" data-aos="fade-right" data-aos-duration="1200" data-aos-delay="200">
                    <img loading="lazy" class="w-full h-full object-cover" src="<?php echo $image_mission['url'] ?>" />
                </div>
                <div class="grid-cols-1 w-[95%] mx-auto py-6 md:py-10 md:px-10">
                    <div class="text-start text-xl font-bold mb-3" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200"><?php echo wpautop(wp_kses_post($title_mission)) ?></div>
                    <div class="text-start w-full md:w-[80%]" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
                        <?php echo wpautop(wp_kses_post($content_mission)) ?>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2">
                <div class="grid-cols-1 w-[95%] mx-auto py-6 pb-10  md:pt-10 md:pr-10 md:pl-20 order-2 md:order-1">
                    <h2 class=" text-xl font-bold mb-3" data-aos="fade-right" data-aos-duration="1200" data-aos-delay="200"><?php echo wpautop(wp_kses_post($title_vision)) ?></h2>
                    <p class=" " data-aos="fade-right" data-aos-duration="1200" data-aos-delay="200">
                        <?php echo wpautop(wp_kses_post($content_vision)) ?>
                    </p>
                </div>
                <div class="grid-cols-1 h-[300px] order-1 md:order-2" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
                    <img loading="lazy" class="w-full h-full object-cover" src="<?php echo $image_vision['url'] ?>" />
                </div>
            </div>
        </div>
    </div>
    <div class="bg-white py-10 md:py-20 text-black">
        <div class="md:max-w-[1200px] w-[95%] mx-auto flex flex-col gap-6">
            <div class="text-start md:text-center text-2xl font-bold" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200">
                <?php echo wpautop(wp_kses_post($title_box_2)) ?>
            </div>
            <div class="text-start md:text-center text-[#1b232e]" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                <?php echo wpautop(wp_kses_post($content_box_2)) ?>
            </div>
            <?php
            $about = get_field('about');
            $box_2 = $about['box_2'];
            $card_1 = $box_2['card_1'];
            $card_2 = $box_2['card_2'];
            $card_3 = $box_2['card_3'];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-white mt-2 md:mt-8" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="200">
                <?php foreach ([$card_1, $card_2, $card_3] as $card) :
                    $title = $card['title'];
                    $image = $card['image'];
                ?>
                    <div class="bg-[#232323] rounded-2xl p-10 flex flex-col justify-center items-center gap-10">
                        <img loading="lazy" class="w-16 h-16 object-cover" src="<?php echo esc_url($image['url']); ?>" />
                        <span class="font-bold text-xl w-[85%] mx-auto text-center"><?php echo wpautop(wp_kses_post($title)) ?></span>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>

    <!-- start our team  -->
    <?php
    $our_team = $about['our_team'];
    $title = $our_team['title'];
    $content = $our_team['content'];

    ?>
    <div class="relative bg-center bg-cover "
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg-our-team.jpg');">
        <div class="absolute inset-0 bg-[#ba1f19] opacity-90 z-0"></div>
        <div class="relative max-w-[1200px] w-[95%] mx-auto py-10 md:py-20 z-10 flex flex-col gap-4">
            <h3 class="text-2xl text-center font-bold" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200"><?php echo wpautop(wp_kses_post($title)) ?></h3>
            <div data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                <div class="text-start md:text-center">
                    <?php echo wpautop(wp_kses_post($content)) ?>
                </div>
            </div>
        </div>
    </div>
    <!-- end our team  -->

    <!-- start contact  -->

    <?php
    set_query_var('bg_class', 'bg-white');
    get_template_part('component/contact');
    ?>


    <!-- end contact  -->

    <div class="max-w-[1200px] w-[95%] mx-auto py-10 md:py-20">
        <?php
        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'orderby'        => 'date',
            'order'          => 'DESC',
        );

        $recent_posts = new WP_Query($args);

        if ($recent_posts->have_posts()) :
        ?>
            <?php
            $news = get_field('news', 393);
            $title = $news['recent_posts'];
            ?>
            <h3 class="text-3xl font-bold mb-6 text-center "><?php echo esc_html($title) ?></h3>
            <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 ">
                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post();
                    $bg = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/assets/images/background-post.jpg';
                ?>
                    <a href="<?php the_permalink(); ?>">
                        <div class="bg-[linear-gradient(to_bottom,var(--button-color-red)_0%,#232323_40%)] text-white p-3 rounded-2xl flex flex-col gap-4 group shadow shadow-[#0f131a]">
                            <div class="w-full h-[200px] relative">
                                <img loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:rotate-2 group-hover:translate-x-1 group-hover:-translate-y-1 z-0" src="<?php echo esc_url($bg); ?>" alt="<?php the_title(); ?>" />
                            </div>
                            <div class="flex flex-col justify-center items-start">
                                <h3 class="text-lg font-bold mb-2 line-clamp-3 hover:text-gray-300 cursor-pointer"><?php the_title(); ?></h3>
                                <p class="text-gray-300"><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php
        endif;

        wp_reset_postdata();
        ?>
    </div>


    <?php get_footer(); ?>