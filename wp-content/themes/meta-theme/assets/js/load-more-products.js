

jQuery(function ($) {
    let page = 2;
    let loading = false;
    const perPage = parseInt(woocommerce_params.per_page);
    const total = parseInt(woocommerce_params.total);
    $('#load-more').on('click', function () {
        if (loading) return;
        loading = true;
        let skeletonHTML = '<div class="grid grid-cols-2 md:grid-cols-4 gap-6 w-full">';
        for (let i = 0; i < 12; i++) {
            skeletonHTML += `
            <div class="product animate-pulse">
                <div class="h-48 bg-gray-500 rounded mb-4"></div>
                <div class="h-4 bg-gray-500 rounded w-3/4 mb-2"></div>
                <div class="h-4 bg-gray-500 rounded w-1/2"></div>
            </div>`;
        }
        skeletonHTML += '</div>';

        $('.products').append(skeletonHTML);
        $.ajax({
            url: woocommerce_params.ajax_url,
            type: 'POST',
            data: {
                action: 'load_more_products',
                page: page
            },
            success: function (res) {
                $('.products .animate-pulse').remove();

                if (res) {
                    $('.products').append(res);
                    page++;

                    if ((page - 1) * perPage >= total) {
                        $('#load-more').hide();
                    }
                } else {
                    $('#load-more').hide();
                }

                loading = false;
            },
            error: function () {
                $('.products .animate-pulse').remove();
                loading = false;
            }
        });
    });
});



