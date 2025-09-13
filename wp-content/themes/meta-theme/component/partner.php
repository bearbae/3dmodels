<?php
$args = array(
    'post_type'      => 'partners',
    'posts_per_page' => -1,
    'order'          => 'ASC'
);
$partners = new WP_Query($args);
?>
<div class="flex flex-wrap md:gap-16 gap-4 py-2 justify-center items-center" data-aos="zoom-in" data-aos-duration="1200">
    <?php
    if ($partners->have_posts()) :
        while ($partners->have_posts()) : $partners->the_post();
            $logo = get_the_post_thumbnail_url(get_the_ID(), 'medium');
            $background = get_field('background');
            $link = get_field('link');
            if (!$link) $link = '#';
    ?>
            <a href="<?php echo esc_url($link); ?>" target="_blank" class="md:w-[350px] md:h-[200px] w-[184px] h-[120px] border border-[#9f9f9fd1] rounded-lg flex justify-center flex-col items-center relative overflow-hidden cursor-pointer">
                <!-- <div class="md:w-[350px] md:h-[200px] w-[184px] h-[120px] border border-[#9f9f9fd1] rounded-lg flex justify-center flex-col items-center relative overflow-hidden cursor-pointer"> -->
                <?php if ($logo) : ?>
                    <img loading="lazy" class="absolute w-[80%] h-[80%] object-contain transition-opacity duration-500 opacity-100 hover:opacity-0"
                        src="<?php echo esc_url($logo); ?>" alt="<?php the_title(); ?>" />
                <?php endif; ?>

                <?php if (!empty($background['url'])) : ?>
                    <img loading="lazy" class="absolute w-full h-full object-cover transition-opacity duration-500 opacity-0 hover:opacity-100"
                        src="<?php echo esc_url($background['url']); ?>" alt="<?php the_title(); ?> background" />
                <?php endif; ?>
                <!-- </div> -->
            </a>
    <?php
        endwhile;
        wp_reset_postdata();
    endif;
    ?>
</div>