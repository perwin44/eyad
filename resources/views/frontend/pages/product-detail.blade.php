@extends('frontend.layouts.master')
@push('meta')
    @php
        $title = urlencode($product->title ?? '');
        $url = urlencode(url()->current() ?? '');
        $description = urlencode($product->description ?? '');
        $image = urlencode($product->image ?? '');
    @endphp

    @section('content')

        <!-- Navbar & Hero Start -->
        <div class="container-fluid nav-bar p-0">
            <div class="row gx-0 bg-primary px-5 align-items-center">
                <div class="col-lg-3 d-none d-lg-block">
                    <nav class="navbar navbar-light position-relative" style="width: 250px;">
                        <button class="navbar-toggler border-0 fs-4 w-100 px-0 text-start" type="button" data-bs-toggle="collapse"
                            data-bs-target="#allCat">
                            <h4 class="m-0"><i class="fa fa-bars me-2"></i>All Categories</h4>
                        </button>
                        <div class="collapse navbar-collapse rounded-bottom" id="allCat">
                            <div class="navbar-nav ms-auto py-0">
                                <ul class="list-unstyled categories-bars">
                                    @foreach ($parents as $parent)
                                        <li>
                                            <div class="categories-bars-item">
                                                <a href="{{ route('products.indexfront', ['parent' => $parent->id]) }}">
                                                    {{ $parent->name }}
                                                </a>
                                                <span>({{ $parent->children_count }})</span>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
                <div class="col-12 col-lg-9">
                    <nav class="navbar navbar-expand-lg navbar-light bg-primary ">
                        <a href="{{ url('/') }}" class="navbar-brand d-block d-lg-none">
                            <img style="width: 40px"
                                src="{{ $settings?->getFirstMediaUrl('logo') ?: asset('default/avatar.png') }}" alt="Logo">
                        </a>
                        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarCollapse">
                            <span class="fa fa-bars fa-1x"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarCollapse">
                            <div class="navbar-nav ms-auto py-0">
                                <a href="{{ url('/') }}" class="nav-item nav-link ">Home</a>
                                <a href="{{ route('products.indexfront') }}" class="nav-item nav-link active">Shop</a>
                                <div class="nav-item dropdown">
                                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                                    <div class="dropdown-menu m-0">
                                        <a href="bestseller.html" class="dropdown-item">Bestseller</a>
                                        <a href="cart.html" class="dropdown-item">Cart Page</a>
                                        <a href="cheackout.html" class="dropdown-item">Checkout</a>
                                        <a href="404.html" class="dropdown-item">404 Page</a>
                                    </div>
                                </div>
                                <a href="{{ route('contact') }}" class="nav-item nav-link me-2">Contact</a>
                                <div class="nav-item dropdown d-block d-lg-none mb-3">
                                    <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">All
                                        Category</a>
                                    <div class="dropdown-menu m-0">
                                        <ul class="list-unstyled categories-bars">
                                            @foreach ($parents as $parent)
                                                <li>
                                                    <div class="categories-bars-item">
                                                        <a href="">
                                                            {{ $parent->name }}
                                                        </a>
                                                        <span>({{ $parent->children_count }})</span>
                                                    </div>
                                                </li>
                                            @endforeach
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
            <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Single Product</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-white">Single Product</li>
            </ol>
        </div>
        <!-- Single Page Header End -->


        <!-- Single Products Start -->
        <div class="container-fluid shop py-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-5 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                        <form role="search" action="{{ route('products.indexfront') }}" method="get">
                            <div class="input-group w-100 mx-auto d-flex mb-4">
                                <input type="search" name="keyword" value="{{ request('keyword') }}" class="form-control p-3"
                                    placeholder="keywords" aria-describedby="search-icon-1">
                                <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                            </div>
                        </form>
                        <div class="product-categories mb-4">
                            <h4>Products Categories</h4>
                            <ul class="list-unstyled">
                                @foreach ($parents as $parent)
                                    <li>
                                        <div class="categories-item">
                                            <a href="{{ route('products.indexfront', ['parent' => $parent->id]) }}" class="text-dark"><i
                                                    class="fas fa-apple-alt text-secondary me-2"></i>
                                                {{ $parent->name }}</a>
                                            <span>({{ $parent->children_count }})</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="additional-product mb-4">
                            {{-- @if ($selectedType)
                                <h4>Select By {{ $selectedType->name }}</h4>
                            @endif
                            <div class="mb-3">
                                @foreach ($variationTypes as $type)
                                    <a href="{{ request()->fullUrlWithQuery(['type' => $type->id]) }}"
                                        class="btn btn-sm {{ optional($selectedType)->id == $type->id ? 'btn-primary' : 'btn-outline-primary' }}">
                                        {{ $type->name }}
                                    </a>
                                @endforeach
                            </div> --}}
                            @foreach ($variationTypes as $type)
                                <div class="mb-3">
                                    <h4>{{ $type->name }}</h4>

                                    @foreach ($type->options as $option)
                                        @php
                                            $image =
                                                $option->getFirstMediaUrl('images') ?:
                                                $product->getFirstMediaUrl('images');
                                        @endphp

                                        <div>
                                            <input type="radio" name="variation_{{ $type->id }}"
                                                class="variation-option" data-type="{{ $type->id }}"
                                                value="{{ $option->id }}" data-image="{{ $image }}">
                                            <label>{{ $option->name }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>


                    {{-- @php
                        $matchedVariation = $product->getMatchedVariation(request('option'));
                        $image = $product->getImageForOptions($matchedVariation?->variation_type_option_ids ?? []);
                    @endphp --}}



                    <div class="col-lg-7 col-xl-9 wow fadeInUp" data-wow-delay="0.1s">
                        <div id="product-variations" data-variations='@json($product->variations)'>
                        </div>
                        <div class="row g-4 single-product">
                            <div class="col-xl-6">
                                <div class="single-carousel owl-carousel">
                                    {{-- الصورة الأساسية --}}
                                    <div class="single-item"
                                        data-dot="<img class='img-fluid' 
                                    src='{{ $product->getFirstMediaUrl('images', 'small') ?: asset('img/product-11.png') }}' 
                                    alt='{{ $product->title }}'>">
                                        <div class="single-inner bg-light rounded">
                                            <img id="main-product-image"
                                                src="{{ $product->getFirstMediaUrl('images', 'small') ?: asset('img/product-11.png') }}"
                                                class="img-fluid rounded" alt="{{ $product->title }}">
                                        </div>
                                    </div>
                                    @php
                                        // Get variation images from options that have images
                                        $variationImages = collect();
                                        if ($product->options && $product->options->count() > 0) {
                                            foreach ($product->options as $option) {
                                                $optionImages = $option->getMedia('images');
                                                if ($optionImages && $optionImages->count() > 0) {
                                                    foreach ($optionImages as $image) {
                                                        $variationImages->push($image);
                                                    }
                                                }
                                            }
                                        }
                                        $hasVariationImages = $variationImages->isNotEmpty();
                                    @endphp
                                    {{-- إذا في variation images --}}
                                    @if ($hasVariationImages)
                                        @foreach ($variationImages as $media)
                                            <div class="single-item"
                                                data-dot="<img class='img-fluid' src='{{ $media->getUrl('') }}'>">
                                                <div class="single-inner bg-light rounded"> {{-- Try using original URL if conversion doesn't work --}} <img
                                                        src="{{ $media->getUrl() }}" class="img-fluid rounded"
                                                        alt="Variation image">
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>



                            <div class="col-xl-6">
                                <h4 class="fw-bold mb-3">{{ $product->title }}</h4>
                                <p class="mb-3">Category: {{ $product->category->name ?? 'No Category' }}</p>
                                <h5 id="product-price" class="fw-bold">
                                    {{ number_format($initialPrice, 2) }} $
                                </h5>
                                <div class="d-flex mb-4">
                                    @for ($i = 1; $i <= round($averageRating ?? 0); $i++)
                                        @if ($i <= round($averageRating ?? 0))
                                            <i class="fa fa-star text-warning"></i>
                                        @else
                                            <i class="fa fa-star text-muted"></i>
                                        @endif
                                    @endfor
                                </div>
                                <div class="mb-3">
                                    {{-- Facebook --}}
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}"
                                        target="_blank" rel="noopener"
                                        class="btn btn-primary d-inline-block rounded text-white py-1 px-4 me-2">
                                        <i class="fab fa-facebook-f me-1"></i> Share
                                    </a>

                                    {{-- Twitter / X --}}
                                    <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $title }}"
                                        target="_blank" rel="noopener"
                                        class="btn btn-secondary d-inline-block rounded text-white py-1 px-4 ms-2">
                                        <i class="fab fa-twitter me-1"></i> Share
                                    </a>
                                </div>
                                <div class="d-flex flex-column mb-3">
                                    <small>Product SKU: N/A</small>
                                    @if ($product->quantity > 0)
                                        <small>Available: <strong class="text-primary">{{ $product->quantity }} items in
                                                stock</strong></small>
                                    @else
                                        <small>Out of stock</small>
                                    @endif
                                </div>
                                {!! $product->text !!}

                                <div class="input-group quantity mb-5" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm rounded-circle bg-light border qty-minus">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" name="qty"
                                        class="form-control form-control-sm text-center border-0 product-qty" value="1"
                                        data-rowid="{{ $product->id }}" id="product-qty"> <!-- Add this ID -->
                                    <div class="input-group-btn">
                                        <button class="btn btn-sm rounded-circle bg-light border qty-plus">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>

                                <a href="javascript:;" data-id="{{ $product->id }}" data-variation-ids=""
                                    class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-primary add-cart {{ $product->quantity > 0 ? '' : 'disabled' }}"><i
                                        class="fa fa-shopping-bag me-2 text-white"></i> <span
                                        id="cart-btn-{{ $product->id }}">{{ $product->quantity > 0 ? 'Add to cart' : 'Out of stock' }}</span>
                                </a>
                            </div>
                            <div class="col-lg-12">
                                <nav>
                                    <div class="nav nav-tabs mb-3">
                                        <button class="nav-link active border-white border-bottom-0" type="button"
                                            role="tab" id="nav-about-tab" data-bs-toggle="tab"
                                            data-bs-target="#nav-about" aria-controls="nav-about"
                                            aria-selected="true">Description</button>
                                        <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                            id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                            aria-controls="nav-mission" aria-selected="false">Reviews</button>
                                    </div>
                                </nav>
                                <div class="tab-content mb-5">
                                    <div class="tab-pane active" id="nav-about" role="tabpanel"
                                        aria-labelledby="nav-about-tab">
                                        {!! $product->description !!}
                                    </div>
                                    <div class="tab-pane" id="nav-mission" role="tabpanel"
                                        aria-labelledby="nav-mission-tab">
                                        @forelse($reviews as $review)
                                            <div class="d-flex">
                                                <img src="{{ $review->user?->getFirstMediaUrl('avatar') ?: asset('images/default-user.png') }}"
                                                    class="img-fluid rounded-circle p-3" style="width: 100px; height: 100px;"
                                                    alt="">
                                                <div class="">
                                                    <p class="mb-2" style="font-size: 14px;">
                                                        {{ date('d M Y', strtotime($review->created_at)) }}</p>
                                                    <div class="d-flex justify-content-between">
                                                        <h5>{{ $review->user->name }}</h5>
                                                        <div class="d-flex mb-3">
                                                            @for ($i = 1; $i <= $review->rating; $i++)
                                                                <i class="fa fa-star text-secondary"></i>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    <p>{{ $review->review }} </p>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center"> There is no comment</div>
                                        @endforelse
                                        <div class="mt-5">
                                            @if ($reviews->hasPages())
                                                {{ $reviews->links() }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (auth()->check())
                                <form action="{{ route('review.create', $product->id) }}" method="POST">
                                    @csrf
                                    <h4 class="mb-5 fw-bold">Leave a Reply</h4>
                                    <div class="row g-4">
                                        <div class="col-lg-6">
                                            <div class="border-bottom rounded">
                                                <input type="text" name="name" class="form-control border-0 me-4"
                                                    placeholder="Your Name *">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="border-bottom rounded">
                                                <input type="email" name="email" class="form-control border-0"
                                                    placeholder="Your Email *">
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="border-bottom rounded my-4">
                                                <textarea name="review" id="" class="form-control border-0" cols="30" rows="8"
                                                    placeholder="Your Review *" spellcheck="false"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="d-flex justify-content-between py-3 mb-5">
                                                <div class="d-flex align-items-center">
                                                    <p class="mb-0 me-3">Please rate:</p>

                                                    <div id="rating-stars" class="d-flex align-items-center"
                                                        style="font-size: 18px; cursor: pointer;">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            <i class="fa fa-star text-muted star"
                                                                data-value="{{ $i }}"></i>
                                                        @endfor
                                                    </div>
                                                </div>

                                                <input type="hidden" name="rating" id="rating-value" value="0">
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                                <button type="submit"
                                                    class="btn btn-primary border border-secondary text-primary rounded-pill px-4 py-3">
                                                    Post Comment
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            @else
                                <div class="alert alert-warning text-center">
                                    Please <a href="{{ route('login') }}" class="fw-bold text-decoration-underline">login</a>
                                    first to leave a review.
                                </div>
                            @endif
                        </div>
                    </div>



                </div>
            </div>
        </div>

        <!-- Single Products End -->

        <!-- Related Product Start -->
        <div class="container-fluid related-product">
            <div class="container">
                <div class="mx-auto text-center pb-5" style="max-width: 700px;">
                    <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                        data-wow-delay="0.1s">Related Products</h4>
                    <p class="wow fadeInUp" data-wow-delay="0.2s">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                        Modi, asperiores ducimus sint quos tempore officia similique quia? Libero, pariatur consectetur?</p>
                </div>
                <div class="related-carousel owl-carousel pt-4">
                    @forelse ($latestproducts as $latestproduct)
                        <div class="related-item rounded">
                            <div class="related-item-inner border rounded">
                                <div class="related-item-inner-item">
                                    <img src="{{ $latestproduct->getFirstMediaUrl('images', 'small') ?: asset('img/product-11.png') }}"
                                        class="img-fluid w-100 rounded-top" alt="{{ $latestproduct->title }}">

                                    <div @class(['related-new', 'd-none' => !$latestproduct->hasDiscount()])>
                                        -{{ $latestproduct->discountPercent() }}%
                                    </div>
                                    <div class="related-details">
                                        <a href="#"><i class="fa fa-eye fa-1x"></i></a>
                                    </div>
                                </div>
                                <div class="text-center rounded-bottom p-4">
                                    <a href="#"
                                        class="d-block mb-2">{{ $latestproduct->category->name ?? 'No Category' }}</a>
                                    <a href="#" class="d-block h4">{{ $latestproduct->title }} <br> </a>
                                    @if ($latestproduct->offer_price)
                                        <del class="me-2 fs-5">
                                            ${{ number_format($latestproduct->price, 2) }}
                                        </del>

                                        <span class="text-primary fs-5">
                                            ${{ number_format($latestproduct->offer_price, 2) }}
                                        </span>
                                    @else
                                        <span class="text-primary fs-5">
                                            ${{ number_format($latestproduct->price, 2) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="related-item-add border border-top-0 rounded-bottom  text-center p-4 pt-0">
                                <a href="#" class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i
                                        class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star {{ $i <= round($latestproduct->average_rating) ? 'text-primary' : 'text-muted' }}"></i>
                                        @endfor
                                    </div>
                                    <div class="d-flex">
                                        <a href="#"
                                            class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                                class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>No related products found</p>
                    @endforelse
                </div>
            </div>
        </div>
        <!-- Related Product End -->



    @endsection

    {{-- console.log('Sending variation:', addCartBtn.dataset.variationIds); --}}

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                const priceEl = document.getElementById('product-price');
                const qtyInput = document.getElementById('product-qty');
                const addCartBtn = document.querySelector('.add-cart');

                const variations = JSON.parse(
                    document.getElementById('product-variations').dataset.variations
                );

                const basePrice = {{ $initialPrice }};

                function getSelectedOptions() {
                    let selected = [];

                    document.querySelectorAll('.variation-option:checked').forEach(el => {
                        selected.push(parseInt(el.value));
                    });

                    return selected.sort();
                }

                function findMatchingVariation(selectedOptions) {
                    if (selectedOptions.length === 0) return null;

                    let matches = variations.filter(v => {
                        let ids = typeof v.variation_type_option_ids === 'string'
                            ? JSON.parse(v.variation_type_option_ids)
                            : v.variation_type_option_ids;

                        ids = ids.map(Number);

                        return selectedOptions.every(opt => ids.includes(opt));
                    });

                    if (matches.length === 0) return null;

                    // if multiple matches → return cheapest
                    return matches.reduce((min, v) => v.price < min.price ? v : min, matches[0]);
                }

                function updateUI() {
                    const selectedOptions = getSelectedOptions();
                    let qty = parseInt(qtyInput.value) || 1;

                    let price = basePrice;

                    if (selectedOptions.length > 0) {
                        const match = findMatchingVariation(selectedOptions);

                        if (match) {
                            price = match.price;

                            // save variation ids
                            addCartBtn.dataset.variationId = match.id;
                        }
                    }

                    // ✅ UPDATE PRICE
                    priceEl.textContent = (price * qty).toFixed(2) + ' $';

                    // ✅ UPDATE IMAGE
                    const firstSelected = document.querySelector('.variation-option:checked');

                    if (firstSelected && firstSelected.dataset.image) {
                        const newImage = firstSelected.dataset.image;

                        //$('#main-product-image').attr('src', newImage);
                        //$('.single-carousel').trigger('to.owl.carousel', [0]);
                    }
                }

                // 🎯 VARIATION CHANGE
                document.querySelectorAll('.variation-option').forEach(el => {
                    el.addEventListener('change', updateUI);
                });

                // 🎯 QTY +
                document.querySelector('.qty-plus').addEventListener('click', function(e) {
                    e.preventDefault();
                    qtyInput.value = (parseInt(qtyInput.value) || 1) + 1;
                    updateUI();
                });

                // 🎯 QTY -
                document.querySelector('.qty-minus').addEventListener('click', function(e) {
                    e.preventDefault();
                    qtyInput.value = Math.max(1, (parseInt(qtyInput.value) || 1) - 1);
                    updateUI();
                });

                // initial
                updateUI();
            });
        </script>
    @endpush
