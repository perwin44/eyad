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
                                    <a href="cheackout.html" class="dropdown-item  active">Checkout</a>
                                    <a href="404.html" class="dropdown-item">404 Page</a>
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
        <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Checkout Page</h1>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Checkout</li>
        </ol>
    </div>
    <!-- Single Page Header End -->

    <!-- Searvices Start -->
    <div class="container-fluid px-0">
        <div class="row g-0">
            <div class="col-6 col-md-4 col-lg-2 border-start border-end wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-4">
                    <div class="d-inline-flex align-items-center">
                        <i class="fas fa-money-bill-wave fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Cash On Delivery</h6>
                            <p class="mb-0">🛡️ Guarantee</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.2s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fab fa-telegram-plane fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Free Shipping</h6>
                            <p class="mb-0">Free shipping (on over 100$)</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-life-ring fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Support 24/7</h6>
                            <p class="mb-0">We support online 24 hrs a day</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.4s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-credit-card fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Receive Gift Card</h6>
                            <p class="mb-0">👀 → stay tuned</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.5s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-lock fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Secure Payment</h6>
                            <p class="mb-0">We Value Your Security</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.6s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-blog fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Online Service</h6>
                            <p class="mb-0">⚡ → fast online service</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Searvices End -->


    <!-- Checkout Page Start -->
    <div class="container-fluid bg-light overflow-hidden py-5">
        <div class="container py-5">
            <h1 class="mb-4 wow fadeInUp" data-wow-delay="0.1s">Billing details</h1>
            <form method="POST" id="checkOutForm">
                @csrf

                <input type="hidden" name="shipping_method_id" id="shipping_method_id">
                <input type="hidden" name="payment_method" id="payment_method">
                <div class="row g-5">
                    <div class="col-md-12 col-lg-6 col-xl-6 wow fadeInUp shipping_address"  data-wow-delay="0.1s">
                        <div class="row">
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">First Name<sup>*</sup></label>
                                    <input type="text" class="form-control text-dark" name="first_name" value="{{ old('first_name', $user->name ?? '') }}" required>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6">
                                <div class="form-item w-100">
                                    <label class="form-label my-3">Last Name<sup>*</sup></label>
                                    <input type="text" class="form-control text-dark"  name="last_name" value="{{ old('last_name', $user->last_name ?? '') }}" required>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="form-item">
                            <label class="form-label my-3">Company Name<sup>*</sup></label>
                            <input type="text" class="form-control">
                        </div> --}}
                        <div class="form-item">
                            <label class="form-label my-3">Address <sup>*</sup></label>
                            <input type="text" class="form-control text-dark" placeholder="House Number Street Name" name="address" value="{{ old('address', $user->address ?? '') }}" required>
                        </div>
                        <div class="form-item">
                            <label class="form-label my-3">Town/City<sup>*</sup></label>
                            <input type="text" class="form-control text-dark" name="city" value="{{ old('city', $user->city ?? '') }}" required>
                        </div>
                        <div class="form-item">
                            <label class="form-label my-3">Country<sup>*</sup></label>
                            <select name="country" class="form-control custom-select select_2 text-dark" required>
                                <option value="" disabled selected>Select Country</option>

                                @foreach (config('options.countries') as $key => $value)
                                    <option value="{{ $value }}" @selected(old('country', $user->country ?? '') == $value)>
                                        {{ $value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <div class="form-item">
                            <label class="form-label my-3">Postcode/Zip<sup>*</sup></label>
                            <input type="text" class="form-control">
                        </div> --}}
                        <div class="form-item">
                            <label class="form-label my-3">Mobile<sup>*</sup></label>
                            <input type="tel" class="form-control text-dark" name="mobile" value="{{ old('mobile', $user->mobile ?? '') }}" required>
                        </div>
                        <div class="form-item">
                            <label class="form-label my-3">Email Address<sup>*</sup></label>
                            <input type="email" class="form-control text-dark" name="email" value="{{ old('email', $user->email ?? '') }}" required>
                        </div>
                        {{-- <div class="form-check my-3">
                            <input type="checkbox" class="form-check-input" id="Account-1" name="Accounts"
                                value="Accounts">
                            <label class="form-check-label" for="Account-1">Create an account?</label>
                        </div> --}}
                        <hr>
                        {{-- <div class="form-check my-3">
                            <input class="form-check-input" type="checkbox" id="Address-1" name="Address"
                                value="Address">
                            <label class="form-check-label" for="Address-1">Ship to a different address?</label>
                        </div> --}}
                        <div class="form-item">
                            <textarea name="text" class="form-control text-dark" spellcheck="false" cols="30" rows="11"
                                placeholder="Order Notes (Optional)" name="note" ></textarea>
                        </div>
                    </div>

                    

                    <div class="col-md-12 col-lg-6 col-xl-6 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr class="text-center">
                                        <th scope="col" class="text-start">Name</th>
                                        <th scope="col">Model</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($cartItems as $cartItem)
                                        <tr class="text-center">
                                            <th scope="row" class="text-start py-4">
                                                {{ $cartItem->product->title }}
                                                @php($selectedOptions = $cartItem->selectedOptions())
                                                @if($selectedOptions->isNotEmpty())
                                                    <small class="text-muted d-block">
                                                        @foreach($selectedOptions as $option)
                                                            {{ $option->variationType?->name ?? 'Option' }}: {{ $option->name }}@if(! $loop->last) | @endif
                                                        @endforeach
                                                    </small>
                                                @endif
                                            </th>
                                            <td class="py-4">{{ $cartItem->product->category->name }}</td>
                                            <td class="py-4">${{ number_format($cartItem->unitPrice(), 2) }}</td>
                                            <td class="py-4">{{ $cartItem->quantity }}</td>
                                            <td class="py-4">${{ number_format($cartItem->totalPrice(), 2) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">Your cart is empty.</td>
                                        </tr>
                                    @endforelse
                                    <tr>
                                        <th scope="row"></th>
                                        <td class="py-4"></td>
                                        <td class="py-4"></td>
                                        <td class="py-4">
                                            <p class="mb-0 text-dark py-2">Subtotal</p>
                                        </td>
                                        <td class="py-4">
                                            <div class="py-2 text-center border-bottom border-top">
                                                <p class="mb-0 text-dark">${{ number_format($cartSubtotal, 2) }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th scope="row"></th>
                                        <td class="py-4">
                                            <p class="mb-0 text-dark py-4">Shipping</p>
                                        </td>
                                        <td colspan="3" class="py-4 text-end">

                                        <h6 class="mb-3">Available Shipping</h6>

                                        @forelse($shippingMethods as $method)

                                            @if($method->type === 'min_cost' && $mainCartTotal >= $method->min_cost)
                                                
                                                <div class="form-check d-flex justify-content-end align-items-center gap-2 mb-2">
                                                    
                                                    <input 
                                                        class="form-check-input shipping_method border-0 m-0"
                                                        name="shipping_method"
                                                        value="{{ $method->id }}"
                                                        data-cost="{{ $method->cost }}"
                                                        type="radio"
                                                        id="shipping_{{ $method->id }}"
                                                        {{ $selectedShippingId == $method->id ? 'checked' : '' }}
                                                    >

                                                    <label class="form-check-label m-0" for="shipping_{{ $method->id }}">
                                                        {{ $method->name }} - 
                                                        @if($method->cost == 0)
                                                            <span class="text-success fw-bold">Free</span>
                                                        @else
                                                            {{ number_format($method->cost, 2) }}
                                                        @endif
                                                    </label>

                                                </div>

                                            @elseif($method->type === 'flat_cost')

                                                <div class="form-check d-flex justify-content-end align-items-center gap-2 mb-2">
                                                    
                                                    <input 
                                                        class="form-check-input shipping_method border-0 m-0"
                                                        name="shipping_method"
                                                        value="{{ $method->id }}"
                                                        data-cost="{{ $method->cost }}"
                                                        type="radio"
                                                        id="shipping_{{ $method->id }}"
                                                        {{ $selectedShippingId == $method->id ? 'checked' : '' }}
                                                    >

                                                    <label class="form-check-label m-0" for="shipping_{{ $method->id }}">
                                                        {{ $method->name }} - 
                                                        @if($method->cost == 0)
                                                            <span class="text-success fw-bold">Free</span>
                                                        @else
                                                            {{ number_format($method->cost, 2) }}
                                                        @endif
                                                    </label>

                                                </div>

                                            @endif

                                        @empty
                                            <small class="text-muted d-block text-end">No shipping rule configured yet.</small>
                                        @endforelse

                                    </td>
                                    </tr>
                                    <tr>
                                        <th scope="row"></th>
                                        <td class="py-4">
                                            <p class="mb-0 text-dark text-uppercase py-2">TOTAL</p>
                                        </td>
                                        <td class="py-4"></td>
                                        <td class="py-4"></td>
                                        <td class="py-4">
                                            <div class="py-2 text-center border-bottom border-top">
                                                <strong 
                                                    id="cart-total" 
                                                    data-base="{{ $cartSubtotal }}"
                                                    data-discount="{{ $couponDiscount }}"
                                                    class="text-dark"
                                                >
                                                    ${{ number_format($cartTotal, 2) }}
                                                </strong>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        {{-- <div class="row g-0 text-center align-items-center justify-content-center border-bottom py-2">
                            <div class="col-12">
                                <div class="form-check text-start my-2">
                                    <input type="checkbox" class="form-check-input bg-primary border-0" id="Transfer-1"
                                        name="Transfer" value="Transfer">
                                    <label class="form-check-label" for="Transfer-1">Direct Bank Transfer</label>
                                </div>
                                <p class="text-start text-dark">Make your payment directly into our bank account. Please
                                    use your Order ID as the payment reference. Your order will not be shipped until the
                                    funds have cleared in our account.</p>
                            </div>
                        </div>
                        <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-2">
                            <div class="col-12">
                                <div class="form-check text-start my-2">
                                    <input type="checkbox" class="form-check-input bg-primary border-0" id="Payments-1"
                                        name="Payments" value="Payments">
                                    <label class="form-check-label" for="Payments-1">Check Payments</label>
                                </div>
                            </div>
                        </div> --}}
                        <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-2">
                            <div class="col-12">
                                <div class="form-check text-start my-2">
                                    <input type="radio" class="form-check-input bg-primary border-0 payment-method" id="Delivery-1"
                                        name="Delivery" value="cod">
                                    <label class="form-check-label" for="Delivery-1">Cash On Delivery</label>
                                </div>
                            </div>
                        </div>
                        <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-2">
                            <div class="col-12">
                                <div class="form-check text-start my-2">
                                    <input type="radio" class="form-check-input bg-primary border-0 payment-method" id="Paypal-1"
                                        name="Paypal" value="paypal">
                                    <label class="form-check-label" for="Paypal-1">Paypal</label>
                                </div>
                            </div>
                        </div>
                        <small class="text-danger" id="paymentError" style="display: none;">Please select a payment method</small>
                        <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                            <div id="formErrors" class="alert alert-danger d-none mb-3"></div>
                            <button type="button"
                                class="place-order-btn btn btn-primary border-secondary py-3 px-4 text-uppercase w-100 text-primary">
                                Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Checkout Page End -->

@endsection

@push('scripts')
<script>
$(document).ready(function () {

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function calculateTotal() {
        let subtotal = parseFloat($('#cart-total').data('base')) || 0;
        let discount = parseFloat($('#cart-total').data('discount')) || 0;
        let shipping = 0;

        let selected = $('.shipping_method:checked');

        if (selected.length) {
            shipping = parseFloat(selected.data('cost')) || 0;
            $('#shipping_method_id').val(selected.val());
        }

        let total = subtotal - discount + shipping;
        if (total < 0) total = 0;

        $('#cart-total').text("$" + total.toFixed(2));
    }

    calculateTotal();

    $('.shipping_method').on('change', function () {
        calculateTotal();
    });

    // behave like radio
    $('.payment-method').on('change', function () {
        $('.payment-method').not(this).prop('checked', false);
    });

    $('.place-order-btn').on('click', function (e) {
    e.preventDefault();

    let selected = $('.shipping_method:checked');
    let payment = $('.payment-method:checked').val();

    $('#paymentError').hide();
    $('#formErrors').addClass('d-none').html('');

    // Sync hidden inputs RIGHT before serialize
    if (selected.length) {
        $('#shipping_method_id').val(selected.val());
    }

    let shipping = $('#shipping_method_id').val();

    if (!shipping) {
        $('#formErrors')
            .removeClass('d-none')
            .html('Please select a shipping method');
        return;
    }

    if (!payment) {
        $('#paymentError').show();
        return;
    }

    $('#payment_method').val(payment);

        $('#payment_method').val(payment);

        $.ajax({
            url: "{{ route('payment.form-submit') }}",
            method: "POST",
            data: $('#checkOutForm').serialize(),

            beforeSend: function () {
                $('.place-order-btn')
                    .prop('disabled', true)
                    .html('<i class="fa fa-spinner fa-spin"></i> Processing...');
            },

            success: function (response) {
                if (response.status === 'success') {
                    window.location.href = response.redirect_url;
                } else {
                    $('#formErrors')
                        .removeClass('d-none')
                        .html(response.message || 'Something went wrong');
                }
            },

            error: function (xhr) {
                $('.place-order-btn')
                    .prop('disabled', false)
                    .html('Place Order');

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let html = '<ul class="mb-0">';

                    Object.keys(errors).forEach(function (key) {
                        html += `<li>${errors[key][0]}</li>`;
                    });

                    html += '</ul>';

                    $('#formErrors')
                        .removeClass('d-none')
                        .html(html);
                } else {
                    $('#formErrors')
                        .removeClass('d-none')
                        .html('Server error. Try again.');
                }
            }
        });
    });

});
</script>
@endpush