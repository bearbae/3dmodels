<?php
/*
Template Name: Privacy Page
*/
?>

<?php get_header(); ?>

<div class="w-full bg-white mt-20 pb-10 text-[var(--text-color-gray)]">
    <div class=" md:max-w-[1200px] w-[95%] mx-auto my-8">
        <?php
        $content_privacy = get_field('content_privacy');
        $title = $content_privacy['title'];
        $description = $content_privacy['description'];
        $content = $content_privacy['content'];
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