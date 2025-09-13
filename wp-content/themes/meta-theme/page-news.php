<?php
/*
Template Name: New Page
*/
?>

<?php get_header(); ?>
<div class="md:max-w-[1200px] w-[95%] m-auto ">
    <div class="text-center py-12 mt-10">
        <?php
        $news = get_field("news");
        $title_news = $news['title'];
        $introduce_new = $news['introduce'];
        ?>
        <img loading="lazy" src='<?php echo get_template_directory_uri(); ?>/assets/images/logo.png' alt="Logo" class="mx-auto mb-4 h-[80px] ">
        <div class="text-4xl font-bold tracking-wide"><?php echo wpautop(wp_kses_post($title_news)) ?></div>
        <div class="mt-4 text-gray-400 max-w-2xl mx-auto">
            <?php echo wpautop(wp_kses_post($introduce_new)) ?>
        </div>
    </div>
    <!-- tag -->
    <div class="mb-12 grid grid-cols-1 md:grid-cols-4 gap-4">
        <?php
        $current_tag = isset($_GET['tag']) ? sanitize_text_field($_GET['tag']) : '';
        $tags = get_terms(array(
            'taxonomy' => 'post_tag',
            'hide_empty' => false,
            'orderby'    => 'term_id',
            'order'      => 'ASC'
        ));
        $trending_tag = (object) [
            'slug' => '',
            'name' => (get_locale() === 'vi') ? 'Top bài viết' : 'Trending Post'
        ];
        array_unshift($tags, $trending_tag);
        if ($tags) {
            foreach ($tags as $tag) {
                $active_class = ($current_tag === $tag->slug) ? 'bg-[var(--button-color-red)] text-white border-white' : 'bg-white text-[var(--text-color-red)] border-[var(--button-color-red)]';
                echo '<a href="?tag=' . esc_attr($tag->slug) . '">';
                echo '<div class="text-center px-4 py-3 rounded-3xl border-2 hover:border-white hover:bg-[var(--button-color-red)] cursor-pointer hover:text-white ' . $active_class . '">';
                echo esc_html($tag->name);
                echo '</div>';
                echo '</a>';
            }
        } else {
            echo '<div class="flex justify-center items-center">
            <p class="mt-2">No tags</p>
                </div>';
        }
        ?>
    </div>

    <div id="post-container" class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 pb-16">
        <?php
        $tag_slug = isset($_GET['tag']) ? sanitize_text_field($_GET['tag']) : '';
        $args = array(
            'post_type' => 'post',
            'posts_per_page' => 10
        );
        if ($tag_slug && $tag_slug !== '') {
            $args['tag'] = $tag_slug;
        }
        $query = new WP_Query($args);

        if ($query->have_posts()) :
            while ($query->have_posts()) : $query->the_post();
                $background = get_the_post_thumbnail_url(get_the_ID(), 'full');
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
                            <img loading="lazy" class="w-full h-full object-cover transition-transform duration-500 ease-in-out group-hover:rotate-2 group-hover:translate-x-1 group-hover:-translate-y-1 z-0" src="<?php echo esc_url($background) ?>" />
                        </div>
                        <div class=" flex flex-col justify-center items-start">
                            <h3 class="text-lg font-bold mb-2 line-clamp-3 hover:text-gray-300 cursor-pointer"><?php the_title(); ?></h3>
                            <p class="text-gray-300 "><?php echo wp_trim_words(get_the_excerpt(), 15, '...'); ?></p>
                        </div>

                    </div>
                </a>
        <?php
            endwhile;
            wp_reset_postdata();
        endif;
        ?>
    </div>
    <div>
        <?php
        global $wp_query;
        if ($query->found_posts > $query->post_count) :
            echo '<div class="text-center mb-[68px]">';
            echo '<button id="load-more-btn" data-page="2" class="px-6 py-3 rounded-xl border-2 hover:border-[var(--button-color-red)] hover:bg-white border-white bg-[var(--button-color-red)] cursor-pointer text-white hover:text-[var(--text-color-red)] ">
           ' . ((get_locale() === 'vi' ? 'Đọc Thêm' : 'Read More')) . '
            </button>';
            echo '</div>';
        endif;
        ?>
    </div>

</div>
<!-- start component contact  -->
<?php
set_query_var('bg_class', 'bg-white');
get_template_part('component/contact');
?>

<!-- end component contact  -->
<?php get_footer() ?>