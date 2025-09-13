function attachQuantityEvents() {
    const minusButtons = document.querySelectorAll('.quantity .minus');
    const plusButtons = document.querySelectorAll('.quantity .plus');

    minusButtons.forEach(button => {
        button.addEventListener('click', function () {
            const input = this.nextElementSibling;
            const step = parseFloat(input.step) || 1;
            let value = parseFloat(input.value) || 0;
            value = Math.max(value - step, parseFloat(input.min) || 0);
            input.value = value;
            input.dispatchEvent(new Event('change'));
        });
    });

    plusButtons.forEach(button => {
        button.addEventListener('click', function () {
            const input = this.previousElementSibling;
            const step = parseFloat(input.step) || 1;
            let value = parseFloat(input.value) || 0;
            const max = parseFloat(input.max);
            if (!isNaN(max)) {
                value = Math.min(value + step, max);
            } else {
                value += step;
            }
            input.value = value;
            input.dispatchEvent(new Event('change'));
        });
    });

    document.querySelectorAll('input.qty').forEach(function (input) {
        input.addEventListener('change', function () {
            const updateBtn = document.querySelector('[name="update_cart"]');
            if (updateBtn) {
                updateBtn.disabled = false;
                updateBtn.click();
            }
        });
    });
};

document.addEventListener('DOMContentLoaded', attachQuantityEvents);

jQuery(document.body).on('updated_wc_div', function () {
    attachQuantityEvents();
});


// scroll up

const scrollTopBtn = document.getElementById('scrollTopBtn');

window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
        scrollTopBtn.style.display = 'flex';
    } else {
        scrollTopBtn.style.display = 'none';
    }
});

scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});


// dong mo sidebar filter
function initFilter(toggleId, sidebarId, closeId, overlayId) {
    const toggle = document.getElementById(toggleId);
    const sidebar = document.getElementById(sidebarId);
    const closeBtn = document.getElementById(closeId);
    const overlay = document.getElementById(overlayId);

    if (!toggle || !sidebar || !closeBtn || !overlay) return;

    function openSidebar() {
        sidebar.classList.add('active');
        overlay.classList.add('active');
    }

    function closeSidebar() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    }

    toggle.addEventListener('click', (e) => {
        e.preventDefault();
        openSidebar();
    });
    closeBtn.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);
}

initFilter('filter-toggle-mobile', 'filter-sidebar-mobile', 'filter-close-mobile', 'filter-overlay-mobile');
initFilter('filter-toggle-desktop', 'filter-sidebar-desktop', 'filter-close-desktop', 'filter-overlay-desktop');
initFilter('menu-tonggle', 'menu-sidebar', 'menu-close', 'menu-overlay');
initFilter('mini-cart-tonggle', 'cart-mini', 'cart-mini-close', 'cart-mini-overlay');



//sắp xêp order by
document.addEventListener('DOMContentLoaded', () => {
    const orderbySelected = document.getElementById('orderby-selected');
    const options = document.querySelectorAll('.orderby-option');
    const params = new URLSearchParams(window.location.search);
    const currentOrderby = params.get('orderby') || 'date';
    let matchedOption = Array.from(options).find(opt => opt.getAttribute('data-value') === currentOrderby);
    if (matchedOption) {
        orderbySelected.textContent = matchedOption.textContent;
    }

    options.forEach(option => {
        option.addEventListener('click', () => {

            const value = option.getAttribute('data-value');
            const text = option.textContent;

            orderbySelected.textContent = text;

            const form = document.createElement('form');
            form.method = 'GET';
            form.action = window.location.pathname;

            const inputOrderby = document.createElement('input');
            inputOrderby.type = 'hidden';
            inputOrderby.name = 'orderby';
            inputOrderby.value = value;
            form.appendChild(inputOrderby);

            params.forEach((val, key) => {
                if (!['orderby', 'paged', 'submit'].includes(key)) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = val;
                    form.appendChild(input);
                }
            });

            document.body.appendChild(form);
            form.submit();
        });
    });
});


// Sử dụng thư viện SweetAlert2 thêm popup 
jQuery(document).ready(function ($) {
    $(document).on('click', '.ajax_add_to_cart', function () {
        $("#loading-overlay")
            .removeClass("hidden")
            .addClass("flex");
    });
    $(document.body).on('added_to_cart', function (event, fragments, cart_hash, $button) {
        if ($button.hasClass('buy_now_button')) {
            return;
        }
        $("#loading-overlay")
            .addClass("hidden")
            .removeClass("flex");
        let productName = $button.attr('aria-label') || 'Sản phẩm';
        let productImg = $button.data('product_image') || '';

        Swal.fire({
            title: 'Item added to cart',
            html: `
                <div class="flex gap-[15px] items-center justify-start">
                    ${productImg ? `<img src="${productImg}" class="w-[200px] h-auto rounded-[5px]" />` : ''}
                    <div>
                        <strong>${productName}</strong><br>
                    </div>
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'View cart',
            cancelButtonText: 'Continue shopping',
            focusConfirm: false,
            customClass: {
                popup: 'rounded-xl',
                title: 'text-xl font-bold !text-[#008e00] mb-4',
                confirmButton: 'bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 cursor-pointer',
                cancelButton: 'bg-gray-300 text-black px-4 py-2 rounded hover:bg-gray-400 ml-2 cursor-pointer'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '/cart';
            }
        });
    });
});


// xóa item trong mini cart
jQuery(function ($) {
    $(document).on('click', '.mini-cart-remove', function (e) {
        e.preventDefault();

        let removeLink = $(this).attr('href');

        $.get(removeLink, function () {
            $.ajax({
                url: wc_cart_fragments_params.wc_ajax_url.replace('%%endpoint%%', 'get_refreshed_fragments'),
                type: 'POST',
                success: function (data) {
                    if (data && data.fragments) {
                        $.each(data.fragments, function (key, value) {
                            $(key).replaceWith(value);
                        });
                    }
                }
            });
        });
    });
});


jQuery(function ($) {
    $('form.checkout').on('change', 'input[name="payment_method"]', function () {
        $('.payment-content').slideUp();
        $(this).closest('.wc_payment_method').find('.payment-content').slideDown();
    });
});




// xử lý buy now
jQuery(function ($) {
    $(document).on('click', '.buy_now_button', function (e) {
        e.preventDefault();
        jQuery('#loading-overlay').removeClass('hidden').addClass('flex');
        var $thisbutton = $(this),
            $form = $thisbutton.closest('form.cart'),
            id = $thisbutton.val() || $form.find('input[name=add-to-cart]').val(),
            quantity = $form.find('input[name=quantity]').val() || 1;
        var data = {
            product_id: id,
            quantity: quantity
        };
        $.post(wc_add_to_cart_params.wc_ajax_url.toString().replace('%%endpoint%%', 'add_to_cart'), data, function (response) {
            if (!response) return;
            if (response.error && response.product_url) {
                window.location = response.product_url;
                return;
            }

            if (response.fragments) {
                $.each(response.fragments, function (key, value) {
                    $(key).replaceWith(value);
                });

                $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $thisbutton]);
                window.location.href = my_cart_params.checkout_url;
            }
        });
    });
});

// button place order
jQuery(function ($) {
    $("form.checkout").on("submit", function () {
        $("#loading-overlay").removeClass("hidden").addClass("flex");
    });
});


// scroll to load posts
document.addEventListener("DOMContentLoaded", function () {
    let loading = false;
    const container = document.getElementById("post-container");
    const btn = document.getElementById("load-more-btn");

    btn.addEventListener("click", function () {
        if (loading) return;
        loading = true;

        let page = parseInt(btn.dataset.page);
        let skeletonHTML = '';
        for (let i = 0; i < 10; i++) {
            skeletonHTML += `
            <div class="skeleton animate-pulse">
                <div class="h-48 bg-gray-700 rounded mb-4"></div>
                <div class="h-4 bg-gray-600 rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-gray-600 rounded w-1/2"></div>
            </div>`;
        }
        container.insertAdjacentHTML("beforeend", skeletonHTML);

        let xhr = new XMLHttpRequest();
        xhr.open("POST", my_cart_params.ajax_url, true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhr.onload = function () {
            container.querySelectorAll(".skeleton").forEach(el => el.remove());

            if (xhr.status === 200 && xhr.responseText.trim() !== "") {
                container.insertAdjacentHTML("beforeend", xhr.responseText);
                btn.dataset.page = page + 1;
                loading = false;
            } else {
                btn.style.display = "none";
            }
        };
        xhr.send("action=load_more_posts&page=" + page);
    });
});

// Ẩn nội dung mô tả sản phẩm nếu quá dài

document.addEventListener("DOMContentLoaded", function () {
    function initToggle(contentId, btnId, overlayId) {
        const content = document.getElementById(contentId);
        const toggleBtn = document.getElementById(btnId);
        const fadeOverlay = document.getElementById(overlayId);

        if (!content || !toggleBtn) return;

        const showMoreText = toggleBtn.dataset.showmore;
        const showLessText = toggleBtn.dataset.showless;

        toggleBtn.addEventListener("click", function () {
            if (content.classList.contains("max-h-80")) {
                content.classList.remove("max-h-80", "overflow-hidden");
                if (fadeOverlay) fadeOverlay.style.display = "none";
                toggleBtn.textContent = showLessText;
            } else {
                content.classList.add("max-h-80", "overflow-hidden");
                if (fadeOverlay) fadeOverlay.style.display = "block";
                toggleBtn.textContent = showMoreText;
            }
        });
    }

    initToggle("description-content", "toggle-btn", "fade-overlay");
    initToggle("description-content-mobile", "toggle-btn-mobile", "fade-overlay-mobile");
});


document.getElementById('yt-video').addEventListener('load', function () {
    document.querySelector('.video-poster').style.display = 'none';
});

document.addEventListener("DOMContentLoaded", function () {
    particlesJS("particles-js", {
        "particles": {
            "number": { "value": 80 },
            "size": { "value": 3 },
            "opacity": {
                "value": 0.3
            }
        },
        "interactivity": {
            "events": {
                "onhover": { "enable": true, "mode": "repulse" }
            }
        }
    });
});


const typingSpeed = 100; // ms cho 1 ký tự
const erasingSpeed = 50; // ms cho 1 ký tự khi xóa
const delayBetweenTexts = 1000; // ms delay giữa các text

let textIndex = 0;
let charIndex = 0;
let isDeleting = false;

const typewriterDiv = document.getElementById("typewriter");
const texts = JSON.parse(typewriterDiv.dataset.texts);

function type() {
    const currentText = texts[textIndex];

    if (!isDeleting) {
        typewriterDiv.textContent = currentText.substring(0, charIndex + 1);
        charIndex++;

        if (charIndex === currentText.length) {
            isDeleting = true;
            setTimeout(type, delayBetweenTexts);
        } else {
            setTimeout(type, typingSpeed);
        }
    } else {
        typewriterDiv.textContent = currentText.substring(0, charIndex - 1);
        charIndex--;

        if (charIndex === 0) {
            isDeleting = false;
            textIndex = (textIndex + 1) % texts.length;
            setTimeout(type, typingSpeed);
        } else {
            setTimeout(type, erasingSpeed);
        }
    }
}

window.addEventListener("DOMContentLoaded", type);



