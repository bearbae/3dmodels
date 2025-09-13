<?php
/*
Template Name: Contact Component
*/
?>

<?php
$contact_page_id = pll_get_post(1216);
$contact = get_field('contact', $contact_page_id);
$title_1 = $contact['title_1'];
$title_2 = $contact['title_2'];
$introduce = $contact['introduce'];
$company_stats = $contact['company_stats'];
$success_project = $company_stats['success_project'];
$success_rate = $company_stats['success_rate'];
$pro_team_members = $company_stats['pro_team_members'];
$years_of_experience = $company_stats['years_of_experience'];
$bg_class = get_query_var('bg_class', 'bg-[var(--button-color-red)]');
?>

<div class="w-full <?php echo esc_attr($bg_class); ?> px-2 py-10 md:py-20 text-[#000]">
    <div class="w-full px-2 py-8 md:max-w-[1200px] m-auto bg-[#f8f9fa] rounded-2xl md:p-8">
        <div class="grid grid-cols-1 md:grid-cols-[1.5fr_2.5fr] gap-8">
            <div class="space-y-4">
                <h2 class="text-2xl md:text-3xl font-bold md:text-start text-center" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title_1)) ?></h2>
                <div class="grid grid-cols-2 lg:grid-cols-2 gap-4" data-aos="fade-up" data-aos-duration="1200">
                    <?php
                    $stats = [
                        [
                            'icon'   => 'chart.png',
                            'number' => $success_project['number'],
                            'suffix' => '+',
                            'label'  => $success_project['title'],
                        ],
                        [
                            'icon'   => 'rating.png',
                            'number' => $success_rate['number'],
                            'suffix' => '%',
                            'label'  => $success_rate['title'],
                        ],
                        [
                            'icon'   => 'group.png',
                            'number' => $pro_team_members['number'],
                            'suffix' => '+',
                            'label'  => $pro_team_members['title'],
                        ],
                        [
                            'icon'   => 'clock.png',
                            'number' => $years_of_experience['number'],
                            'suffix' => '+',
                            'label'  => $years_of_experience['title'],
                        ],
                    ];
                    ?>
                    <?php foreach ($stats as $item): ?>
                        <div class="border border-red-500 rounded-lg p-4 flex flex-col items-start gap-2">
                            <div class="border border-red-500 rounded-lg p-2">
                                <img loading="lazy" class="w-7 h-7" src="<?php echo get_template_directory_uri(); ?>/assets/icons/<?php echo esc_attr($item['icon']); ?>" />
                            </div>
                            <h2 class="text-2xl font-bold leading-none counter"
                                data-target="<?php echo esc_attr($item['number']); ?>"
                                data-suffix="<?php echo esc_attr($item['suffix']); ?>">
                                0
                            </h2>
                            <p class="text-gray-600 text-[16px] leading-none">
                                <?php echo esc_html($item['label']); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>

            <div class="" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                <div class=" m-auto flex flex-col gap-4 justify-center items-center md:justify-start md:items-start z-10 relative mb-4 ">
                    <h2 class="text-2xl md:text-3xl font-bold md:text-start text-center" data-aos="fade-up" data-aos-duration="1200"><?php echo wpautop(wp_kses_post($title_2)) ?></h2>
                    <div class="md:w-full md:m-auto text-[#6c757d]" data-aos="fade-up" data-aos-duration="1200">
                        <div class="text-start">
                            <?php echo wpautop(wp_kses_post($introduce)) ?>
                        </div>
                    </div>
                </div>
                <?php echo do_shortcode('[contact-form-7 id="df72239" title="Contact_form"]'); ?>
            </div>
        </div>
    </div>
</div>