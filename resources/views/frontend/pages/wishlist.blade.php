@extends('frontend.layouts.master')

@section('content')

<!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar p-0">
        <div class="row gx-0 bg-primary px-5 align-items-center">
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="navbar navbar-light position-relative" style="width: 250px;">
                    <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button"
                        data-bs-toggle="collapse" data-bs-target="#allCat">
                        <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4>
                    </button>
                    <div class="collapse navbar-collapse rounded-bottom" id="allCat">
                        <div class="navbar-nav ms-auto py-0">
                            <ul class="list-unstyled categories-bars">
                                @foreach($parents as $parent)
                                    <li>
                                        <div class="categories-bars-item">
                                            <a href="{{ route('products.indexfront', ['parent' => $parent->id]) }}">
                                                {{ $parent->name }}
                                            </a>
                                            <span>({{ $parent->children_count }})</span>
                                        </div>
                                    </li>
                                @endforeach
                                {{-- <li>
                                    <div class="categories-bars-item">
                                        <a href="#">Electronics & Computer</a>
                                        <span>(5)</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="categories-bars-item">
                                        <a href="#">Laptops & Desktops</a>
                                        <span>(2)</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="categories-bars-item">
                                        <a href="#">Mobiles & Tablets</a>
                                        <span>(8)</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="categories-bars-item">
                                        <a href="#">SmartPhone & Smart TV</a>
                                        <span>(5)</span>
                                    </div>
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-12 col-lg-9">
                <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                    <a href="{{ url('/') }}" class="navbar-brand d-block d-lg-none">
                        {{-- <h1 class="display-5 text-secondary m-0"><i
                                class="fas fa-shopping-bag text-white me-2"></i>Electro</h1> --}}
                        <img style="width: 40px" src="{{ $settings->getFirstMediaUrl('logo') }}" alt="Logo"> 
                    </a>
                    <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse">
                        <span class="fa fa-bars fa-1x"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav ms-auto py-0">
                            <a href="{{ url('/') }}" class="nav-item nav-link ">Home</a>
                            <a href="{{ route('products.indexfront') }}" class="nav-item nav-link ">Shop</a>
                            {{-- <a href="single.html" class="nav-item nav-link">Single Page</a> --}}
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle active" data-bs-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu m-0">
                                    <a href="bestseller.html" class="dropdown-item">Bestseller</a>
                                    <a href="cart.html" class="dropdown-item ">Cart Page</a>
                                    <a href="cheackout.html" class="dropdown-item">Checkout</a>
                                    <a href="{{ route('wishlist.index') }}" class="dropdown-item active">Wishlist Page</a>
                                </div>
                            </div>
                            <a href="{{ route('contact') }}" class="nav-item nav-link me-2">Contact</a>
                            <div class="nav-item dropdown d-block d-lg-none mb-3">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">All Category</a>
                                <div class="dropdown-menu m-0">
                                    <ul class="list-unstyled categories-bars">
                                        <li>
                                            <div class="categories-bars-item">
                                                    <a href="">
                                                        {{ $parent->name }}
                                                    </a>
                                                <span>({{ $parent->children_count }})</span>
                                            </div>
                                        </li>
                                        {{-- <li>
                                            <div class="categories-bars-item">
                                                <a href="#">Electronics & Computer</a>
                                                <span>(5)</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">Laptops & Desktops</a>
                                                <span>(2)</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">Mobiles & Tablets</a>
                                                <span>(8)</span>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="#">SmartPhone & Smart TV</a>
                                                <span>(5)</span>
                                            </div>
                                        </li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <a href="" class="btn btn-secondary rounded-pill py-2 px-4 px-lg-3 mb-3 mb-md-3 mb-lg-0"><i
                                class="fa fa-mobile-alt me-2"></i> {{ $settings?->phone }}</a>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Cart Page</h1>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Cart Page</li>
        </ol>
    </div>
    <!-- Single Page Header End -->

    <!-- Cart Page Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Category</th>
                            <th scope="col">Price</th>
                            <th scope="col">Quantity</th>
                            <th scope="col">Total</th>
                            <th scope="col">Handle</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wishlistProducts as $item)
                        <tr>
                            <th scope="row">
                                <div class="py-3">
                                        <p class="mb-1">{{ $item->product->title  }}</p>
                                        @php($selectedOptions = $item->selectedOptions())
                                        @if($selectedOptions->isNotEmpty())
                                            <small class="text-muted d-block">
                                                @foreach($selectedOptions as $option)
                                                    {{ $option->variationType?->name ?? 'Option' }}: {{ $option->name }}@if(! $loop->last) | @endif
                                                @endforeach
                                            </small>
                                        @endif
                                    </div>
                            </th>
                            <td>
                                <p class="mb-0 py-4">{{ $item->product
                                    ? $item->product->department->name . ' / ' . $item->product->category->name
                                    : $item->card?->type
                                }}</p>
                            </td>
                            <td>
                                <div class="py-4">
                                    <p class="mb-0">{{ number_format($item->unitPrice(), 2) }} $</p>
                                    @if($item->hasDiscount())
                                        <small class="text-decoration-line-through text-danger">
                                            {{ number_format($item->product?->price ?? $item->card?->price, 2) }} $
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="input-group quantity py-4" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm rounded-circle bg-light border cart-qty-minus" data-id="{{ $item->id }}">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control form-control-sm text-center border-0 cart-qty-input"
                                        value="{{ $item->quantity }}" data-id="{{ $item->id }}">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm rounded-circle bg-light border cart-qty-plus" data-id="{{ $item->id }}">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="mb-0 py-4" id="product-total-{{ $item->id }}">{{ number_format($item->totalPrice(), 2) }} $</p>
                            </td>
                            <td class="align-middle"><a href="{{ route('wishlist.destory', $item->id) }}" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></a></td>
                        </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">{{ __('No item found') }}</td></tr>
                        @endforelse
                        
                    </tbody>
                </table>
            </div>
            <div class="mt-5">
                <input type="text" id="coupon-code" class="border-0 border-bottom rounded me-5 py-3 mb-4" placeholder="Coupon Code">
                <button id="apply-coupon" class="btn btn-primary rounded-pill px-4 py-3" type="button">Apply Coupon</button>
                <button id="remove-coupon" class="btn btn-danger rounded-pill px-4 py-3 d-none" type="button">Remove Coupon</button>
            </div>
            <div class="row g-4 justify-content-end">
                <div class="col-8"></div>
                <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                    <div class="bg-light rounded">
                        <div class="p-4">
                            <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>
                            <div class="d-flex justify-content-between mb-4">
                                <h5 class="mb-0 me-4">Subtotal:</h5>
                                <strong id="cart-subtotal" data-value="{{ $wishlistTotal  }}">
                                    ${{ number_format($wishlistTotal , 2) }}
                                </strong>
                            </div>
                            <div class="mb-4">
                            <h5 class="d-block mb-2">Available Shipping</h5>
                            @forelse($shippingMethods as $method)

                                @if($method->type === 'min_cost' && $wishlistTotal  >= $method->min_cost)
                                    <div class="form-check">
                                        <input 
                                            class="form-check-input shipping_method"
                                            name="shipping_method"
                                            value="{{ $method->id }}"
                                            data-cost="{{ $method->cost }}"
                                            type="radio"
                                        >
                                        <h6 class="form-check-label shipping_fee">
                                            {{ $method->name }} - 
                                            @if($method->cost == 0)
                                                <span class="text-success fw-bold">Free</span>
                                            @else
                                                {{ number_format($method->cost, 2) }}
                                            @endif
                                        </h6>
                                    </div>

                                @elseif($method->type === 'flat_cost')
                                    <div class="form-check">
                                        <input 
                                            class="form-check-input shipping_method"
                                            name="shipping_method"
                                            value="{{ $method->id }}"
                                            data-cost="{{ $method->cost }}"
                                            type="radio"
                                        >
                                        <h6 class="form-check-label shipping_fee">
                                            {{ $method->name }} - 
                                            @if($method->cost == 0)
                                                <span class="text-success fw-bold">Free</span>
                                            @else
                                                {{ number_format($method->cost, 2) }}
                                            @endif
                                        </h6>
                                    </div>
                                @endif

                            @empty
                                <small class="text-muted">No shipping rule configured yet.</small>
                            @endforelse
                        </div>
                            {{-- <p class="mb-0 text-end">Shipping to Ukraine.</p> --}}
                        </div>
                        <div class="d-flex justify-content-between mb-4">
                            <h5 class="mb-0 me-4">Total:</h5>
                            <strong id="cart-total">
                                ${{ number_format($wishlistTotal , 2) }}
                            </strong>
                            
                        </div>
                        <form action="" id="checkOutForm">
                            <input type="hidden" name="shipping_method_id" value="" id="shipping_method_id">
                        </form>

                        <a href="{{ route('wishlist.move-to-cart') }}"
                        class="submitCartForm btn btn-primary rounded-pill px-4 py-3 text-uppercase mb-4 ms-4">
                        Add to Cart
                        </a>

                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Cart Page End -->

@endsection

@push('scripts')
<script>

    

$(document).ready(function(){

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // =========================
    // INIT
    // =========================
    $('input[name="shipping_method"]').prop('checked', false);
    $('#shipping_method_id').val('');

    // =========================
    // CALCULATE TOTAL
    // =========================
    function calculateTotal() {
    let subtotal = parseFloat($('#cart-subtotal').data('value')) || 0;

    let shipping = 0;
    let selectedShipping = $('.shipping_method:checked');

    if (selectedShipping.length) {
        shipping = parseFloat(selectedShipping.data('cost')) || 0;
    }

    // ✅ If free delivery selected, ignore coupon discount
    let isFreeShipping = selectedShipping.length && shipping === 0;

    let discount = (appliedCoupon && !isFreeShipping) ? parseFloat(appliedCoupon.discount) : 0;

    let discountedSubtotal = subtotal - discount;
    if (discountedSubtotal < 0) discountedSubtotal = 0;

    let total = discountedSubtotal + shipping;

    $('#cart-total').text("$" + total.toFixed(2));
}

    // =========================
    // UPDATE SUMMARY
    // =========================
    function updateCartSummary(newSubtotal) {
        newSubtotal = parseFloat(newSubtotal) || 0;

        $('#cart-subtotal')
            .data('value', newSubtotal)
            .text("$" + newSubtotal.toFixed(2));

        

        calculateTotal();
    }

    // =========================
    // SHIPPING CHANGE
    // =========================
    $(document).off('change', '.shipping_method').on('change', '.shipping_method', function () {
        $('#shipping_method_id').val($(this).val());
        calculateTotal();
    });

    // =========================
    // UPDATE QUANTITY (AJAX)
    // =========================
    function updateQty(id, newQty, inputEl) {

        $.ajax({
            url: "/cart/update-quantity",
            method: "POST",
            data: {
                rowId: id,
                quantity: newQty
            },
            success: function (response) {

                if(response.status === 'success') {

                    // update item total
                    $('#product-total-' + id)
                        .text(parseFloat(response.product_total).toFixed(2) + ' $');

                    // update input value (sync)
                    inputEl.val(newQty);

                    // update subtotal + total
                    updateCartSummary(response.cart_total);

                    // update count (optional)
                    if(response.count !== undefined){
                        $('#cart-count').text(response.count);
                    }
                }
            },
            error: function(xhr){
                console.log(xhr.responseText);
            }
        });
    }

    // =========================
    // PLUS BUTTON
    // =========================
    $(document).off('click', '.cart-qty-plus').on('click', '.cart-qty-plus', function () {

        let input = $(this).closest('.quantity').find('.cart-qty-input');
        let id = input.data('id');
        let currentQty = parseInt(input.val()) || 1;

        let newQty = currentQty + 1;

        updateQty(id, newQty, input);
    });

    // =========================
    // MINUS BUTTON
    // =========================
    $(document).off('click', '.cart-qty-minus').on('click', '.cart-qty-minus', function () {

        let input = $(this).closest('.quantity').find('.cart-qty-input');
        let id = input.data('id');
        let currentQty = parseInt(input.val()) || 1;

        if(currentQty <= 1) return;

        let newQty = currentQty - 1;

        updateQty(id, newQty, input);
    });

    // =========================
    // MANUAL INPUT CHANGE
    // =========================
    $(document).off('change', '.cart-qty-input').on('change', '.cart-qty-input', function () {

        let id = $(this).data('id');
        let qty = parseInt($(this).val());

        if(qty < 1 || isNaN(qty)) qty = 1;

        updateQty(id, qty, $(this));
    });

    

    let appliedCoupon = null;

    // ✅ On page load, check if coupon is already in session and reflect it
@if(session('coupon'))
    appliedCoupon = {
        discount: {{ session('coupon.discount') }}
    };
    $('#remove-coupon').removeClass('d-none');
    $('#apply-coupon').addClass('d-none');
    $('#coupon-code').val('{{ session('coupon.code') }}').prop('disabled', true);
@endif

// ─── Apply Coupon ───────────────────────────────────────
$('#apply-coupon').on('click', function () {
    let code = $('#coupon-code').val().trim();

    if (!code) {
        notyf.error('Please enter a coupon code');
        return;
    }

    $.ajax({
        url: "{{ route('cart.apply-coupon') }}",
        method: "POST",
        data: { code: code },
        success: function (res) {
            appliedCoupon = res;
            calculateTotal();
            notyf.success('Coupon applied');

            // swap buttons
            $('#apply-coupon').addClass('d-none');
            $('#remove-coupon').removeClass('d-none');
            $('#coupon-code').prop('disabled', true);
        },
        error: function (xhr) {
            notyf.error(xhr.responseJSON.message);
        }
    });
});

// ─── Remove Coupon ──────────────────────────────────────
$('#remove-coupon').on('click', function () {
    $.ajax({
        url: "{{ route('cart.remove-coupon') }}",
        method: "POST",
        success: function () {
            appliedCoupon = null;
            calculateTotal();
            notyf.success('Coupon removed');

            // swap buttons back
            $('#remove-coupon').addClass('d-none');
            $('#apply-coupon').removeClass('d-none');
            $('#coupon-code').val('').prop('disabled', false);
        },
        error: function () {
            notyf.error('Failed to remove coupon');
        }
    });
});


$(document).on('click', '.submitCartForm', function(e){
    e.preventDefault();

    if($('#shipping_method_id').val() == ""){
        notyf.error('Shipping method is required');
        return;
    }

    window.location.href = $(this).attr('href');
});

    

});
</script>
@endpush