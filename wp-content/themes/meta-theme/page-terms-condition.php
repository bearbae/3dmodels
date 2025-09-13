<?php
/*
Template Name: Terms Page
*/
?>

<?php get_header(); ?>

<div class="w-full bg-white mt-20 pb-10 text-black">
    <div class=" md:max-w-[1200px] w-[95%] mx-auto my-8">
        <?php
        $content_terms = get_field('content_terms');
        $title = $content_terms['title'];
        $description = $content_terms['description'];
        $content = $content_terms['content'];

        ?>
        <h1 class="text-4xl font-bold text-center py-2"><?php echo esc_html($title) ?></h1>
        <div class="py-2">
            <?php echo wpautop(wp_kses_post($description)) ?>
        </div>
        <div class="custom-ul">
            <?php echo wp_kses_post($content); ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>