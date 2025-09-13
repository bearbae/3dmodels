<?php
/*
Template Name: Footer
*/
?>

<footer class=" w-full bg-[#232323]">
    <button id="scrollTopBtn" class="fixed bottom-6 right-3 md:bottom-17 md:right-10 bg-[var(--button-color-red)] border-0 rounded-full w-12 h-12 text-white  cursor-pointer hidden flex items-center justify-center z-12">
        <img loading="lazy" class="w-4 h-4" src='<?php echo get_template_directory_uri(); ?>/assets/icons/arrow-up.png' />
    </button>
    <div class="flex flex-col pt-10 m-auto w-[95%] md:max-w-[1200px] relative footer-container z-0 overflow-hidden">
        <!-- <div class="flex justify-between pb-10"> -->
        <div class="grid grid-cols-1 md:grid-cols-[1.5fr_1fr_1fr_1.5fr] gap-4 md:gap-12">
            <div class="flex flex-col gap-6">
                <div class="flex justify-center md:justify-start">
                    <div class=" flex gap-2 ">
                        <div class="w-[35px] h-[40px]">
                            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo">
                        </div>
                        <div class="flex flex-col gap-1  items-center">
                            <span class="text-lg font-bold">METAFORCE</span>
                            <span class="text-[9px] text-[#00bfff] ">BUILD YOUR WORLD</span>
                        </div>
                    </div>
                </div>

                <?php
                $footer_page_id = pll_get_post(614);
                $facebook = get_field('facebook', $footer_page_id);
                $instagram = get_field('instagram', $footer_page_id);
                $linkedin = get_field('linkedin', $footer_page_id);
                $artstation = get_field('artstation', $footer_page_id);
                $title_follow = get_field('title_follow', $footer_page_id);
                $description = get_field('description', $footer_page_id);
                $title_service = get_field('title_service', $footer_page_id);
                $title_contact_us = get_field('title_contact_us', $footer_page_id);
                $title_company = get_field('title_company', $footer_page_id);
                $get_in_touch = get_field('get_in_touch', $footer_page_id);
                $metaforce = get_field('metaforce', $footer_page_id);
                ?>
                <div><?php echo wpautop(wp_kses_post($description)) ?></div>
                <div class="flex flex-col gap-4 z-10">
                    <h2 class="md:text-start text-center text-lg font-bold"><?php echo wpautop(wp_kses_post($title_follow)) ?></h2>
                    <div class="flex gap-4 justify-center items-center md:justify-start md:items-start ml-0.5">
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
            <div class="footer-column">
                <h4><?php echo wpautop(wp_kses_post($title_company)) ?></h4>
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer-menu-page',
                    'menu_class'     => 'nav-menu',
                    'container'      => false
                ]);
                ?>
            </div>
            <div class="footer-column">
                <h4><?php echo wpautop(wp_kses_post($title_service)) ?></h4>
                <?php
                wp_nav_menu([
                    'theme_location' => 'footer-menu-service',
                    'menu_class'     => 'nav-menu',
                    'container'      => false
                ]);
                ?>
            </div>
            <div class="footer-column">
                <h4><?php echo wpautop(wp_kses_post($title_contact_us)) ?></h4>
                <?php
                $footer_page_id = pll_get_post(614);
                $contact = get_field('contact', $footer_page_id);
                $address = $contact['address'];
                $mail = $contact['mail'];
                $phone = $contact['phone'];
                ?>
                <div class="flex flex-col gap-4">
                    <div class="flex  gap-2 group">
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
                <a href="<?php echo site_url('/contact-us'); ?>" target="_blank">
                    <div class="flex gap-2 mt-4 md:mt-16 cursor-pointer transition duration-300  hover:animate-bounce-diagonal">
                        <div class="font-bold text-3xl"><?php echo wpautop(wp_kses_post($get_in_touch)) ?></div>
                        <img loading="lazy" class="w-8 h-8 object-contain " src='<?php echo get_template_directory_uri(); ?>/assets/icons/plane-icon-white.png' />
                    </div>
                </a>

            </div>
        </div>
        <div class="meta-text text-[58px] md:text-[176px] font-black text-[#00000000] max-w-[1200px] m-auto text-center flex items-center justify-center mt-4">
            <span>METAFORCE</span>
        </div>
    </div>
    <hr class="w-full  border-gray-500">
    <div class="max-w-[1200px] m-auto py-4">
        <div class="flex justify-betweenitems-center  text-[12px]">
            <div class="text-lg w-full text-center"><?php echo wpautop(wp_kses_post($metaforce)) ?></div>
        </div>
    </div>
    </div>
    <!-- Mobile -->
    <!-- <div class="md:hidden flex flex-col w-[90%] pt-20 pb-10 m-auto ">
        <div class="flex flex-col justify-between pb-4">
            <div class="grid grid-cols-2 gap-6">
                <div class="footer-column">
                    <h4>IMPORTANT LINK</h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-menu-link',
                        'menu_class'     => 'nav-menu',
                        'container'      => false
                    ]);
                    ?>
                </div>
                <div class="footer-column">
                    <h4>OUR PAGES</h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-menu-page',
                        'menu_class'     => 'nav-menu',
                        'container'      => false
                    ]);
                    ?>
                </div>
                <div class="footer-column">
                    <h4>SUPPORT</h4>
                    <?php
                    wp_nav_menu([
                        'theme_location' => 'footer-menu-support',
                        'menu_class'     => 'nav-menu',
                        'container'      => false
                    ]);
                    ?>
                </div>
            </div>

            <div class="flex gap-2 justify-center ">
                <div class="w-[45px] h-[45px]">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="Logo">
                </div>
                <div class="flex flex-col gap-1  items-center">
                    <span class="text-[22px]">METAFORCE</span>
                    <span class="text-[10px] text-[#00bfff] ">BUILD YOUR WORLD</span>
                </div>
            </div>
        </div>
        <hr class="w-full  border-gray-500">

        <div class="flex flex-col mt-4 justify-between items-center text-[#00bfff] text-[12px]">
            <p class="text-sm">@2025 Meta Force</p>
            <div class="flex gap-8 pt-6">
                <img class="w-[18px] h-[18px]" src="<?php echo get_template_directory_uri(); ?>/assets/icons/facebook-icon.png" alt="Logo">
                <img class="w-[18px] h-[18px]" src="<?php echo get_template_directory_uri(); ?>/assets/icons/instagram.png" alt="Logo">
                <img class="w-[18px] h-[18px]" src="<?php echo get_template_directory_uri(); ?>/assets/icons/linkedin-icon.png" alt="Logo">
                <img class="w-[18px] h-[18px]" src="<?php echo get_template_directory_uri(); ?>/assets/icons/artstation.png" alt="Logo">
            </div>
        </div>
    </div> -->
    <script>
        jQuery(document).ready(function($) {
            $('.slider').slick({
                adaptiveHeight: false,
                autoplay: true,
                autoplaySpeed: 2000,
                dots: false,
                arrows: true,
                fade: true,
                prevArrow: '<button class="slick-prev custom-arrow left-4 top-1/2 -translate-y-1/2 z-10 absolute opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 border rounded-full bg-white/15 cursor-pointer border-white w-4 h-4 flex items-center justify-center"><</button>',
                nextArrow: '<button class="slick-next custom-arrow right-4 top-1/2 -translate-y-1/2 z-10 absolute opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 border rounded-full bg-white/15 cursor-pointer border-white w-4 h-4 flex items-center justify-center">></button>',
            });
        });

        document.addEventListener("DOMContentLoaded", function() {
            const header = document.getElementById("site-header");

            function toggleHeaderBg() {
                if (window.scrollY > 50) {
                    header.classList.remove("bg-transparent");
                    header.classList.add("bg-[#232323]", "backdrop-blur-md", "border-b", "border-gray-700/50");
                } else {
                    header.classList.add("bg-transparent");
                    header.classList.remove("bg-[#232323]", "backdrop-blur-md", "border-b", "border-gray-700/50");
                }
            }

            toggleHeaderBg();

            window.addEventListener("scroll", toggleHeaderBg);
        });
    </script>

    <!-- Thêm hiệu ứng text chuyển động -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
        });
    </script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        const swiper = new Swiper(".swiper", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            watchOverflow: false,
            speed: 1000,
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            autoplay: {
                delay: 2000,
                disableOnInteraction: false,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });
    </script>

    <script>
        const swiper_service = new Swiper(".swiper-service", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            pagination: {
                el: ".swiper-service .swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 3
                }
            }
        });
    </script>



    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const counters = document.querySelectorAll(".counter");

            const options = {
                threshold: 0.5
            };

            const startCount = (el) => {
                const target = +el.getAttribute("data-target");
                const suffix = el.getAttribute("data-suffix");
                const duration = 3000;
                let startTime = null;

                const step = (timestamp) => {
                    if (!startTime) startTime = timestamp;
                    const progress = timestamp - startTime;
                    const count = Math.min(Math.floor((progress / duration) * target), target);
                    el.textContent = count + suffix;
                    if (count < target) {
                        requestAnimationFrame(step);
                    }
                };

                requestAnimationFrame(step);
            };

            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        startCount(entry.target);
                        obs.unobserve(entry.target); // Ngừng quan sát khi đã bắt đầu
                    }
                });
            }, options);

            counters.forEach(counter => observer.observe(counter));
        });
    </script>

    <script>
        // document.addEventListener("DOMContentLoaded", () => {
        //     const job = document.getElementById("job");
        //     const jobDetail = document.getElementById("job-detail");
        //     const iconJob = document.getElementById("icon-job");

        //     job.addEventListener("click", () => {
        //         jobDetail.classList.toggle("max-h-0");
        //         jobDetail.classList.toggle("opacity-0");
        //         jobDetail.classList.toggle("max-h-[500px]");
        //         jobDetail.classList.toggle("opacity-100");
        //         iconJob.classList.toggle("rotate-90");
        //     });
        // });


        document.addEventListener("DOMContentLoaded", function() {
            const jobHeaders = document.querySelectorAll(".job-header");

            jobHeaders.forEach(header => {
                header.addEventListener("click", function() {
                    const detail = this.nextElementSibling;
                    const icon = this.querySelector(".job-icon");

                    // Toggle detail with animation
                    if (detail.classList.contains("max-h-0")) {
                        detail.classList.remove("max-h-0", "opacity-0");
                        detail.classList.add("max-h-[1000px]", "opacity-100");
                        icon.classList.add("rotate-90");
                    } else {
                        detail.classList.add("max-h-0", "opacity-0");
                        detail.classList.remove("max-h-[1000px]", "opacity-100");
                        icon.classList.remove("rotate-90");
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (document.querySelector(".single-post")) {
                const newsItem = document.querySelector("#menu-item-536");
                const newsItemVi = document.querySelector("#menu-item-1283");
                if (newsItem) {
                    newsItem.classList.add("current-menu-item");
                }
                if (newsItemVi) {
                    newsItemVi.classList.add("current-menu-item");
                }
            }
            if (document.querySelector(".content-product ")) {
                const productItem = document.querySelector("#menu-item-537");
                const productItemVi = document.querySelector("#menu-item-1402");

                if (productItem) {
                    productItem.classList.add("current-menu-item");
                }
                if (productItemVi) {
                    productItemVi.classList.add("current-menu-item");
                }
            }
        });
    </script>
    <!-- <script>
        const wrapper = document.getElementById("categoryWrapper");
        document.getElementById("prevBtn").addEventListener("click", () => {
            wrapper.scrollBy({
                left: -300,
                behavior: "smooth"
            });
        });
        document.getElementById("nextBtn").addEventListener("click", () => {
            wrapper.scrollBy({
                left: 300,
                behavior: "smooth"
            });
        });
    </script> -->

    <script>
        const wrapper = document.getElementById("categoryWrapper");
        const prevBtn = document.getElementById("prevBtn");
        const nextBtn = document.getElementById("nextBtn");
        const wrapper2 = document.getElementById("categoryWrapper-2");
        const prevBtn2 = document.getElementById("prevBtn-2");
        const nextBtn2 = document.getElementById("nextBtn-2");

        function checkOverflow(wrapper, prevBtn, nextBtn) {
            if (wrapper.scrollWidth > wrapper.clientWidth) {
                prevBtn.classList.remove("hidden");
                nextBtn.classList.remove("hidden");
            } else {
                prevBtn.classList.add("hidden");
                nextBtn.classList.add("hidden");
            }
        }

        function checkScroll(wrapper, prevBtn, nextBtn) {
            if (wrapper.scrollLeft <= 0) {
                prevBtn.classList.add("opacity-50", "pointer-events-none");
            } else {
                prevBtn.classList.remove("opacity-50", "pointer-events-none");
            }

            if (wrapper.scrollLeft + wrapper.clientWidth >= wrapper.scrollWidth) {
                nextBtn.classList.add("opacity-50", "pointer-events-none");
            } else {
                nextBtn.classList.remove("opacity-50", "pointer-events-none");
            }
        }

        function setupCarousel(wrapper, prevBtn, nextBtn) {
            prevBtn.addEventListener("click", () => {
                wrapper.scrollBy({
                    left: -300,
                    behavior: "smooth"
                });
            });

            nextBtn.addEventListener("click", () => {
                wrapper.scrollBy({
                    left: 300,
                    behavior: "smooth"
                });
            });

            window.addEventListener("resize", () => checkOverflow(wrapper, prevBtn, nextBtn));
            wrapper.addEventListener("scroll", () => checkScroll(wrapper, prevBtn, nextBtn));

            checkOverflow(wrapper, prevBtn, nextBtn);
            checkScroll(wrapper, prevBtn, nextBtn);
        }

        setupCarousel(wrapper, prevBtn, nextBtn);
        setupCarousel(wrapper2, prevBtn2, nextBtn2);
    </script>


</footer>
<?php wp_footer(); ?>
</body>

</html>