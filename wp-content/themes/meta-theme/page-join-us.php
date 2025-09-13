<?php
/*
Template Name: Join Us Page
*/
?>

<?php get_header(); ?>

<div class="relative w-full h-[350px] md:h-[700px] bg-cover bg-center flex justify-center items-center flex-col gap-4"
    style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg-hire.png');">
    <div class="absolute inset-0 bg-[#7c010c] opacity-50"></div>
    <?php
    $join_us = get_field('join_us');
    $title = $join_us['title'];
    $content = $join_us['content'];
    ?>
    <div class="w-full text-3xl md:text-5xl font-bold text-center z-2"><?php echo wpautop(wp_kses_post($title)) ?></div>
    <div class="text-center z-2"><?php echo wpautop(wp_kses_post($content)) ?></div>
</div>
<div class="bg-white py-10 md:py-20 text-black">
    <div class="w-[95%] md:max-w-[1200px] mx-auto flex flex-col gap-5 md:gap-10">
        <?php
        $join_us = get_field('join_us');
        $introduce = $join_us['introduce'];
        $title = $introduce['title'];
        $content = $introduce['content'];
        $current_job = $introduce['current_job'];
        $experience_title = $introduce['experience'];
        $job_type_title = $introduce['job_type'];
        ?>
        <div class="text-2xl md:text-3xl font-bold text-center" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200">
            <?php echo wpautop(wp_kses_post($title)) ?>
        </div>
        <div class="text-center text-[#1b232e]" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200">
            <?php echo wpautop(wp_kses_post($content)) ?>
        </div>
        <div class="text-2xl md:text-3xl font-bold text-center" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200">
            <?php echo wpautop(wp_kses_post($current_job)) ?>
        </div>


        <div class="w-full">
            <?php
            $args = array(
                'post_type' => 'job',
                'posts_per_page' => -1
            );
            $jobs = new WP_Query($args);

            if ($jobs->have_posts()) :
                while ($jobs->have_posts()) : $jobs->the_post();
                    $job_info = get_field('job_info');
                    $experience = $job_info['experience'];
                    $job_type   = $job_info['job_type'];
                    $button_link = $job_info['button_link'] ?? null;
            ?>
                    <div class="flex flex-col gap-6 w-full md:w-[90%] mx-auto">
                        <div class="job-header p-4 md:p-8 border border-[#dc0000] rounded-2xl  flex justify-between items-center
                        bg-[radial-gradient(circle_at_bottom_right,rgba(220,38,38,0.4),white_50%)] group cursor-pointer">

                            <div class="flex flex-col justify-between gap-10 w-[85%]">
                                <h4 class="text-2xl font-semibold"><?php the_title(); ?></h4>
                                <p><?php echo esc_html($experience_title) ?> : <?php echo $experience; ?> / <?php echo esc_html($job_type_title) ?> : <?php echo $job_type; ?></p>
                            </div>
                            <div class="w-[15%] flex justify-center">
                                <div class="w-10 h-10 border border-[#dc0000] rounded-full flex justify-center items-center 
                        group-hover:bg-[var(--button-color-red)] transition-colors duration-300 ">
                                    <img loading="lazy" class="job-icon w-[35%] h-[35%] transition-all duration-300  
                        group-hover:brightness-0 group-hover:invert"
                                        src="<?php echo get_template_directory_uri(); ?>/assets/icons/arrow.png" />
                                </div>
                            </div>

                        </div>

                        <div class="job-detail overflow-hidden transition-all duration-500 ease-in-out max-h-0 opacity-0 mb-4">
                            <div class="p-4 md:p-6 border border-[#dc0000] rounded-2xl flex flex-col items-start justify-start">
                                <div class="gap-2 flex flex-col ">
                                    <?php the_content(); ?>
                                </div>
                                <?php if ($button_link) : ?>
                                    <a class="no-underline" target="_blank" href=<?php echo esc_url($button_link['url']) ?>>
                                        <div class="relative overflow-hidden px-6 py-2 bg-[var(--button-color-red)]  text-white rounded-3xl font-bold cursor-pointer group border border-[var(--button-color-red)]">
                                            <div class="relative z-20 ">
                                                <span class="group-hover:text-[var(--text-color-red)]">
                                                    <?php echo esc_html($button_link['title']) ?>
                                                </span>
                                            </div>
                                            <span class="absolute inset-0 bg-white left-0 top-0 w-0 group-hover:w-full transition-all duration-300 ease-out rounded-3xl z-10"></span>
                                        </div>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>


        <!-- start who we are -->
        <?php
        $join_us = get_field('join_us');
        $who_we_are = $join_us['who_we_are'];
        ?>
        <div class="custom-ul">
            <?php echo wpautop(wp_kses_post($who_we_are)) ?>
        </div>
        <!-- end who we are -->
    </div>
</div>


<div class="relative w-full h-auto py-5 md:py-18 bg-cover bg-center flex justify-center items-center flex-col gap-4 text-black"
    style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg-interview.jpg'); background-attachment: fixed;">
    <div class="absolute inset-0 bg-[#ff0016] opacity-60 z-0"></div>
    <?php
    $join_us = get_field('join_us');
    $interview = $join_us['interview'];
    $title = $interview['title'];
    $content = $interview['content'];
    $box_1 = $interview['box_1'];
    $box_2 = $interview['box_2'];
    $box_3 = $interview['box_3'];
    ?>

    <div class="bg-white rounded-xl md:w-[1200px] w-[95%] mx-auto px-3 py-5 py md:px-14 md:py-12 z-10 h-full">
        <div class="pb-4 text-center font-bold text-2xl" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200"><?php echo wpautop(wp_kses_post($title)) ?></div>
        <div class="flex flex-col gap-4 ">
            <div class="text-[#1b232e] text-center md:max-w-[60%] w-full mx-auto" data-aos="fade-down" data-aos-duration="1200" data-aos-delay="200">
                <?php echo wpautop(wp_kses_post($content)) ?>
            </div>
            <?php
            $boxes = [$box_1, $box_2, $box_3];
            $imgs  = ["interview.png", "technical.png", "pratical.png"];

            foreach ($boxes as $index => $box) :
                $title   = $box['title'];
                $content = $box['content'];
                $img     = $imgs[$index];
            ?>
                <div class="p-4 md:p-8 border-2 border-gray-600 shadow-gray-500 shadow-lg  flex md:flex-row flex-col justify-center md:justify-start gap-4 items-center hover:border-2 hover:border-red-600 hover:shadow-xl transition-shadow duration-300 ease-in-out" data-aos="fade-right" data-aos-duration="1200" data-aos-delay="200">
                    <div class=" ">
                        <div class="w-16 h-16 rounded-full bg-[var(--button-color-red)] flex items-center justify-center">
                            <img loading="lazy" class="w-9 h-9 object-contain" src="<?php echo get_template_directory_uri(); ?>/assets/icons/<?php echo esc_attr($img); ?>" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-2 md:items-start md:justify-start items-center justify-center">
                        <div class="text-lg font-bold"><?php echo wpautop(wp_kses_post($title)) ?></div>
                        <div class="text-[#1b232e] text-center md:text-start">
                            <?php echo wpautop(wp_kses_post($content)) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>





<!-- start industry word  -->
<?php
$join_us = get_field('join_us');
$industries_work = $join_us['industries_work'];
$title = $industries_work['title'];
$content = $industries_work['content'];
$item = $industries_work['item'];
$industries = [
    [
        'icon' => 'healthy-care.png',
        'label' => $item['healthy']
    ],
    [
        'icon' => 'ecommerce.png',
        'label' => $item['ecommerce']
    ],
    [
        'icon' => 'education.png',
        'label' => $item['education']
    ],
    [
        'icon' => 'bank.png',
        'label' => $item['banking']
    ],
    [
        'icon' => 'restaurant.png',
        'label' => $item['restaurant']
    ],
    [
        'icon' => 'travel.png',
        'label' => $item['travel']
    ],
    [
        'icon' => 'social.png',
        'label' => $item['social']
    ],
    [
        'icon' => 'game.png',
        'label' => $item['game']
    ],
    [
        'icon' => 'enjoyment.png',
        'label' => $item['enjoyment']
    ],
    [
        'icon' => 'transport.png',
        'label' => $item['transport']
    ],
    [
        'icon' => 'lifestyle.png',
        'label' => $item['lifestyle']
    ],
    [
        'icon' => 'sport.png',
        'label' => $item['sport']
    ],
]
?>
<div class="md:pt-20 pt-10 bg-[#fbfafa]">
    <div class="md:max-w-[1200px] w-[95%] mx-auto flex flex-col gap-8">
        <div class="">
            <div class="text-2xl md:text-3xl text-black text-center font-semibold" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title)) ?></div>
        </div>
        <div class="text-[var(--text-color-gray)] text-center " data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($content)) ?></div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-black">
            <?php foreach ($industries as $industry) : ?>
                <div class="p-4 border border-red-500 rounded-lg hover:shadow-lg hover:shadow-gray-500 flex flex-col justify-between items-center gap-6 transition-shadow duration-300 ease-in-out">
                    <div class="w-18 h-18">
                        <img loading="lazy" class="w-full h-full object-cover" src="<?php echo get_template_directory_uri(); ?>/assets/icons/industries_icon/<?php echo esc_attr($industry['icon']); ?>" />
                    </div>
                    <span class="text-[var(--text-color-gray)]">
                        <?php echo esc_html($industry['label']); ?>
                    </span>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>

<!-- end industry word  -->

<!-- start album photo -->
<div class="md:pt-20 pt-10 bg-[#fbfafa] text-black">
    <div class="w-[95%] md:max-w-[1200px] mx-auto space-y-6">
        <?php
        $join_us = get_field('join_us');
        $life_free = $join_us['life_free'];
        $title = $life_free['title'];
        $content = $life_free['content'];
        ?>
        <div class="flex flex-col gap-6">
            <div class="text-center text-3xl font-bold" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200"><?php echo wpautop(wp_kses_post($title)) ?></div>
            <p class="text-center text-[var(--text-color-gray)] md:w-[60%] md:mx-auto" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200"><?php echo wpautop(wp_kses_post($content)) ?></p>
        </div>
        <?php
        $terms = get_terms(array(
            'taxonomy' => 'photo_category',
            'hide_empty' => false,
        ));

        if (!empty($terms) && !is_wp_error($terms)) :
            foreach ($terms as $term) :
                $photos = new WP_Query(array(
                    'post_type' => 'photo_album',
                    'posts_per_page' => -1,
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'photo_category',
                            'field'    => 'slug',
                            'terms'    => $term->slug,
                        ),
                    ),
                ));
        ?>
                <?php if ($photos->have_posts()) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-[1fr_2fr]">
                        <div class="flex justify-center flex-col items-center">
                            <h3 class="text-3xl font-bold mb-6" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                                <?php echo esc_html($term->name); ?>
                            </h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <?php while ($photos->have_posts()) : $photos->the_post(); ?>
                                <div class="relative group overflow-hidden rounded-sm w-full h-[250px] md:w-[250px] md:h-[150px] " data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <img loading="lazy" class="w-full h-full object-cover rounded-2xl hover:rounded-2xl transition-transform duration-500 group-hover:scale-105"
                                            src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>"
                                            alt="<?php the_title(); ?>" />

                                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/45 group-hover:rounded-2xl translate-y-full group-hover:translate-y-0 duration-500 flex items-center justify-center">
                                            <span class="text-white text-lg font-semibold opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                                <?php echo esc_html($term->name); ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
        <?php
            endforeach;
        endif;
        ?>
    </div>
</div>
<!-- end album photo -->


<!-- start component partner  -->
<?php
$id = 58;
$partner_collab = get_field('partner_collab', $id);
$join_us = get_field('join_us');
$brand = $join_us['brand'];
$title_brand = $brand['title'];
$content_brand = $brand['content'];
?>
<div class="py-10 md:py-20 bg-[#fbfafa]">
    <div class="md:max-w-[1200px] w-[95%] mx-auto flex flex-col gap-8">
        <div class="">
            <div class="text-2xl md:text-3xl text-black text-center font-semibold" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title_brand)) ?></div>
        </div>
        <div class="text-black text-center" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($content_brand)) ?></div>
        <?php get_template_part('component/partner'); ?>
    </div>
</div>
</div>
<!-- end component partner  -->

<!-- start component contact  -->
<?php get_template_part('component/contact'); ?>

<!-- end component contact  -->

<?php get_footer(); ?>