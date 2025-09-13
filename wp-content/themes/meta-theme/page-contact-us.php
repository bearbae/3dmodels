<?php
/*
Template Name: Contact Us Page
*/
?>

<?php get_header(); ?>

<div>

    <?php
    $title = get_field('title');
    $content = get_field('content');
    $button = get_field('button');
    ?>

    <div class="relative w-full h-[250px] md:h-[700px] bg-cover bg-center flex justify-center items-center"
        style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/bg-contact-us.jpg');">
        <div class="absolute inset-0 bg-black/30 z-0"></div>
        <div class="w-full text-3xl md:text-5xl font-bold text-center z-10"><?php echo wpautop(wp_kses_post($title)) ?></div>
    </div>
    <div class=" bg-[#232323]">
        <div class="md:max-w-[1200px] w-[95%] mx-auto py-10 md:py-20">
            <div class="text-2xl font-bold md:text-3xl md:text-center text-start w-full" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($content)) ?></div>
            <div class="mt-10 cursor-pointer" data-aos="fade-up" data-aos-duration="1200">
                <div class="flex justify-center items-center mt-2">
                    <a href="<?php echo esc_url($button['url']) ?>"
                        class="relative overflow-hidden px-6 py-3 bg-[var(--button-color-red)] text-white rounded-3xl font-bold cursor-pointer group">

                        <div class="flex gap-3 justify-center items-center relative z-20">
                            <span class="group-hover:text-[var(--text-color-red)]"><?php echo esc_html($button['title']) ?></span>

                        </div>
                        <span class="absolute inset-0 bg-white left-0 top-0 w-0 group-hover:w-full transition-all duration-300 ease-out rounded-3xl z-10"></span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- start contact  -->

    <?php
    set_query_var('bg_class', 'bg-white');
    wc_get_template_part('/component/contact')
    ?>

    <!-- end contact  -->

    <!-- start information  -->

    <?php wc_get_template_part('/component/information') ?>

    <!-- end information  -->

</div>
<?php get_footer(); ?>