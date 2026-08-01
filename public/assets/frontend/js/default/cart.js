"use strict";

var notyf = new Notyf();

$(function() {
    function updateCartSummary(total) {

    const formatted = Number(total).toFixed(2);

    $('#cart-total-amount').text(formatted + ' $');
    $('#cart-header-total').text('$' + formatted);
}

    function updateCartCount(count) {
        if (typeof count !== 'undefined') {
            $('#cart-count').text(count);
        }
    }

    $('.add-cart').on('click', function(e) {
    e.preventDefault();

    const id = $(this).data('id');
    const type = $(this).data('type');
    const qty = $('#product-qty').val() || 1;

    let variationIds = [];

    

    $('.variation-option:checked').each(function () {
        variationIds.push(parseInt($(this).val()));
    });

    $.ajax({
        method: 'POST',
        url: route('cart.store', id),
        data: {
            type: type,
            _token: csrfToken,
            variation_option_ids: variationIds,
            qty: qty
        },
        beforeSend: function() {
            $('#cart-btn-' + id).text('Adding...');
        },
        success: function(data) {
            if (data.status === 'success') {
                updateCartCount(data.cart_count);
                updateCartSummary(data.cart_total);

                notyf.success(data.message);

                $('#cart-btn-' + id).text('Added!');
                setTimeout(() => {
                    $('#cart-btn-' + id).text('Add to cart');
                }, 1500);
            }
        },
        error: function(xhr) {
            const errorMessage = xhr.responseJSON?.message || 'Error adding to cart';
            $('#cart-btn-' + id).text('Add to cart');
            notyf.error(errorMessage);
        }
    });
});
    $(document).on('click', '.cart-item-remove', function(e) {
        e.preventDefault();
        const id = $(this).data('id');

        $.ajax({
            method: 'DELETE',
            url: route('cart.destroy', id),
            data: { _token: csrfToken },
            success: function(data) {
                if (data.status === 'success') {
                    updateCartCount(data.cart_count);
                    updateCartSummary(data.cart_total);
                    window.location.reload();
                }
            }
        });
    });

    function sendQuantityUpdate(rowId, quantity) {
        $.ajax({
            method: 'POST',
            url: route('cart.update-quantity'),
            data: {
                _token: csrfToken,
                rowId: rowId,
                quantity: quantity,
            },
            success: function(data) {
                if (data.status === 'success') {
                    $('#product-total-' + rowId).text(parseFloat(data.product_total).toFixed(2) + ' $');
                    updateCartSummary(data.cart_total);
                    updateCartCount(data.count);
                    notyf.success(data.message);
                }
            },
            error: function(xhr) {
                notyf.error(xhr.responseJSON?.message || 'Unable to update quantity');
                window.location.reload();
            }
        });
    }

    $(document).on('click', '.cart-qty-plus', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const input = $('.cart-qty-input[data-id="' + id + '"]');
        const quantity = parseInt(input.val() || '1', 10) + 1;
        input.val(quantity);
        sendQuantityUpdate(id, quantity);
    });

    $(document).on('click', '.cart-qty-minus', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const input = $('.cart-qty-input[data-id="' + id + '"]');
        const quantity = Math.max(1, parseInt(input.val() || '1', 10) - 1);
        input.val(quantity);
        sendQuantityUpdate(id, quantity);
    });

    $(document).on('change', '.cart-qty-input', function() {
        const id = $(this).data('id');
        const quantity = Math.max(1, parseInt($(this).val() || '1', 10));
        $(this).val(quantity);
        sendQuantityUpdate(id, quantity);
    });

          // add product to wishlist
    $('.btn-wishlist').on('click', function(e){
        e.preventDefault();
        let id = $(this).data('id');
        let url = $(this).data('url');

        $.ajax({
            method: 'GET',
            url: url,
            data: {id:id},
            success:function(data){
                if(data.status === 'success'){
                    $('#wishlist_count').text(data.count)
                    notyf.success(`${data.message}`);
                }else if(data.status === 'error'){
                    notyf.error(`${data.message}`);
                }
            },
            error: function(data){
                console.log(data);
            }
        })
    })
});