<?php
/*
Template Name: information Component
*/
?>

<div class="w-full grid grid-cols-1 md:grid-cols-2 bg-white">
    <div class="col-span-1">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.8829230399447!2d105.79889947476846!3d20.997329688858326!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135acbc0ae51a77%3A0x58be021212faea5!2zTmcuIDkwIMSQLiBLaHXhuqV0IER1eSBUaeG6v24sIFRoYW5oIFh1w6JuIFRydW5nLCBUaGFuaCBYdcOibiwgSMOgIE7hu5lpLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1756115656931!5m2!1svi!2s"
            width="100%"
            height="400"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
    <div class="col-span-1 px-3 py-10 md:px-10 " style="background-color: #3b2222;">
        <h3 class="text-3xl md:text-4xl font-bold mb-4">Metaforce</h3>
        <?php
        $footer_page_id = pll_get_post(614);
        $contact = get_field('contact', $footer_page_id);
        $address = $contact['address'];
        $mail = $contact['mail'];
        $phone = $contact['phone'];
        ?>
        <div class="flex flex-col gap-4">
            <div class="flex gap-2 group">
                <div class="w-5 h-5">
                    <img loading="lazy" class="max-w-full max-h-full object-contain block group-hover:hidden" src='<?php echo get_template_directory_uri(); ?>/assets/icons/phone-white.png' />
                    <img loading="lazy" class="max-w-full max-h-full object-contain hidden group-hover:block" src='<?php echo get_template_directory_uri(); ?>/assets/icons/phone-red.png' />
                </div>
                <div class="flex-1">
                    <p class="text-[16px]">
                        <a href="tel:<?php echo esc_html($phone); ?>" class="underline group-hover:text-[#ba1f19]">
                            <?php echo esc_html($phone); ?>
                        </a>
                    </p>
                </div>
            </div>
            <div class="flex   gap-2 group">
                <div class="w-5 h-5">
                    <img loading="lazy" class="max-w-full max-h-full object-contain block group-hover:hidden" src='<?php echo get_template_directory_uri(); ?>/assets/icons/mail-white.png' />
                    <img loading="lazy" class="max-w-full max-h-full object-contain hidden group-hover:block" src='<?php echo get_template_directory_uri(); ?>/assets/icons/mail-red.png' />
                </div>
                <div class="flex-1">
                    <p class="text-[16px]">
                        <a href="mailto:<?php echo esc_html($mail); ?>" class="underline hover:text-[#ba1f19]">
                            <?php echo esc_html($mail); ?>
                        </a>
                    </p>
                </div>
            </div>
            <div class="flex  gap-2 group">
                <div class="w-5 h-5">
                    <img loading="lazy" class="max-w-full max-h-full object-cover block group-hover:hidden" src='<?php echo get_template_directory_uri(); ?>/assets/icons/location-white.png' />
                    <img loading="lazy" class="max-w-full max-h-full object-cover hidden group-hover:block" src='<?php echo get_template_directory_uri(); ?>/assets/icons/location-red.png' />
                </div>
                <div class="flex-1">
                    <p class="text-[16px]">
                        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($address); ?>" target="_blank" class="underline hover:text-[#ba1f19]">
                            <?php echo esc_html($address); ?>
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <?php
        $settings_id = 614;
        $facebook = get_field('facebook', $settings_id);
        $instagram = get_field('instagram', $settings_id);
        $linkedin = get_field('linkedin', $settings_id);
        $artstation = get_field('artstation', $settings_id);
        ?>
        <div class="flex flex-col gap-4 z-10 mt-4">
            <div class="flex gap-4 justify-start items-start ml-0.5">
                <?php foreach ([$facebook, $instagram, $linkedin, $artstation] as $social) :
                    $icon = $social['icon'];
                    $link = $social['link'];
                ?>
                    <div class="footer-logo w-9 h-9 rounded-full border-2 border-white hover:bg-red-600 cursor-pointer flex justify-center items-center transform transition duration-300 hover:scale-110">
                        <a class="w-[50%] h-[50%]" target="_blank" href="<?php echo esc_url($link); ?>">
                            <img loading="lazy" class="w-full h-full" src="<?php echo esc_url($icon['url']); ?>" alt="<?php echo esc_attr($icon['alt']); ?>">
                        </a>
                    </div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
</div>