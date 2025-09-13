document.addEventListener('DOMContentLoaded', function () {
    const sliders = document.querySelectorAll('.related-swiper');
    if (!sliders.length) return;

    sliders.forEach((el) => {
        const totalSlides = el.querySelectorAll('.swiper-slide').length;
        const enableNav = totalSlides > 4;
        const enableLoop = totalSlides > 4;
        new Swiper(el, {
            slidesPerView: 4,
            slidesPerGroup: 4,
            spaceBetween: 20,
            loop: enableLoop,
            navigation: enableNav ? {
                nextEl: el.querySelector('.swiper-button-next'),
                prevEl: el.querySelector('.swiper-button-prev'),
            } : false,
            pagination: {
                el: el.querySelector('.swiper-pagination'),
                clickable: true,
                dynamicBullets: true
            },
            breakpoints: {
                0: { slidesPerView: 2, spaceBetween: 12 },
                480: { slidesPerView: 2, spaceBetween: 16 },
                768: { slidesPerView: 3, spaceBetween: 18 },
                1024: { slidesPerView: 4, spaceBetween: 20 },
            }
        });
    });
});



