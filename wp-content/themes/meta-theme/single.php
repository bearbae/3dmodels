<!-- trang post tin tức -->

<?php get_header(); ?>

<div class="single-post bg-white">
    <div class="relative h-[350px] md:h-[400px] bg-no-repeat bg-cover bg-center" style="background-image: url('<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/assets/images/backgroud-introduce.png'; ?>');">
        <div class="absolute bg-black/50 inset-0 z-0"></div>
        <div class=" w-[95%] md:w-[60%] mx-auto h-full m-auto flex flex-col justify-center items-center ">
            <h1 class="md:text-4xl text-2xl text-center font-bold mb-4 z-5"><?php the_title(); ?></h1>
        </div>
    </div>
    <div class="md:w-full px-2 md:px-10 grid grid-cols-1 md:grid-cols-[1fr_2fr_1fr] gap-4 md:gap-8 mb-8  text-[var(--text-color-gray)]">
        <div class="flex md:justify-start md:items-start justify-center items-center">
            <div class="sticky top-[120px] mt-6">
                <?php echo do_shortcode('[ez-toc]'); ?>
            </div>
        </div>
        <div>
            <div class="my-2 md:my-6 border-b border-gray-300/20 pb-2">
                <?php
                $locale = get_locale();
                if ($locale === 'vi') {

                    echo get_the_date('d/m/Y');
                } else {
                    echo get_the_date('F j, Y');
                }
                ?> <?php the_author(); ?>
            </div>
            <div class="custom-ul">
                <?php wp_kses_post(the_content()); ?>
            </div>
        </div>

        <div>
            <div class="sticky top-[120px] mt-6">
                <div class="bg-[linear-gradient(to_bottom,#d1403b_0%,#232323_60%)] text-white rounded-xl shadow">
                    <div class="w-full h-[150px]">
                        <img loading="lazy" class="w-full h-full object-cover rounded-t-xl z-0" src="<?php echo get_template_directory_uri() ?>/assets/images/bg-hire.png" />
                    </div>
                    <?php
                    $news = get_field('news', 393);
                    $box_right = $news['box_right_detail_post'];
                    $content = $box_right['content'];
                    $button = $box_right['button'];
                    ?>
                    <div class="md:p-6 p-4">
                        <div class="text-white text-sm custom-ul">
                            <?php echo wp_kses_post($content) ?>
                        </div>
                        <div class="flex justify-center items-center mt-2">
                            <a href="<?php echo esc_url($button['url']); ?>"
                                class="relative overflow-hidden px-6 py-3 bg-[var(--button-color-red)] text-white rounded-3xl font-bold cursor-pointer group">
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
            </div>
        </div>

    </div>
    <hr class="w-full border-[1px] border-[#d3d3d3]" />
    <div class=" w-[95%] md:max-w-[1200px] md:m-auto mx-auto mt-8 pt-10">
        <?php
        $category = wp_get_post_categories(get_the_ID());
        if (!empty($category)) {
            $arg = array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'post__not_in' => array(get_the_ID()),
                'category__in' => $category
            );

            $related_posts = new WP_Query($arg);

            if ($related_posts->have_posts()) :
        ?>
                <?php
                $news = get_field('news', 393);
                $title = $news['related_posts'];
                ?>
                <h3 class="text-2xl font-bold mb-6 text-black text-center"><?php echo esc_html($title) ?></h3>
                <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-16">
                    <?php
                    while ($related_posts->have_posts()) : $related_posts->the_post();
                        $bg = get_the_post_thumbnail_url(get_the_ID(), 'full') ?: get_template_directory_uri() . '/assets/images/background-post.jpg';
                        $permalink = get_permalink();
                    ?>

                        <a href="<?php the_permalink(); ?>">
                            <div class="bg-[linear-gradient(to_bottom,var(--button-color-red)_0%,#232323_40%)] text-white p-3 rounded-2xl flex flex-col gap-4 group shadow shadow-[#0f131a]">
                                <div class="w-full h-[200px] relative ">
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
                                    <img loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:rotate-2 group-hover:translate-x-1 group-hover:-translate-y-1 z-0" src="<?php echo esc_url($bg) ?>" />
                                </div>
                                <div class=" flex flex-col justify-center items-start">
                                    <h3 class="text-lg font-bold mb-2 line-clamp-3 hover:text-gray-300 cursor-pointer"><?php the_title(); ?></h3>
                                    <p class="text-gray-300 "><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                                </div>

                            </div>
                        </a>
                    <?php
                    endwhile;
                    ?>
                </div>
        <?php
            endif;

            wp_reset_postdata();
        }
        ?>
    </div>
</div>
<!-- start information  -->

<?php wc_get_template_part('/component/information') ?>

<!-- end information  -->
<!-- start contact  -->

<?php
set_query_var('bg_class', 'bg-white');
wc_get_template_part('/component/contact')
?>

<!-- end contact  -->

<?php get_footer(); ?>