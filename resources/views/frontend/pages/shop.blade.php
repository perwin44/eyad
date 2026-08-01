@extends('frontend.layouts.master')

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
        <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Shop Page</h1>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Shop</li>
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


    <!-- Products Offer Start -->
    <div class="container-fluid bg-light py-5">
        <div class="container">
            <div class="row g-4">
                @foreach($banners as $banner)
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <a href="#" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                        <div>
                            <p class="text-muted mb-3">{{ $banner->title }}</p>
                            <h3 class="text-primary">{{ $banner->type }}</h3>
                            <h1 class="display-3 text-secondary mb-0">{{ $banner->discount }}% <span
                                    class="text-primary fw-normal">Off</span></h1>
                        </div>
                        <img src="{{ $banner->getFirstMediaUrl('image') }}" class="img-fluid" alt="">
                    </a>
                </div>
                @endforeach
                {{-- <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                    <a href="#" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                        <div>
                            <p class="text-muted mb-3">Find The Best Whatches for You!</p>
                            <h3 class="text-primary">Smart Whatch</h3>
                            <h1 class="display-3 text-secondary mb-0">20% <span
                                    class="text-primary fw-normal">Off</span></h1>
                        </div>
                        <img src="img/product-2.png" class="img-fluid" alt="">
                    </a>
                </div> --}}
            </div>
        </div>
    </div>
    <!-- Products Offer End -->


    <!-- Shop Page Start -->
    <div class="container-fluid shop py-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="product-categories mb-4">
                        <h4>Products Categories</h4>
                        <ul class="list-unstyled">
                            <li>
                                @foreach($parents as $parent)
                                <div class="categories-item">
                                    <a href="{{ route('products.indexfront', ['parent' => $parent->id]) }}" class="text-dark"><i class="fas fa-apple-alt text-secondary me-2"></i>
                                        {{ $parent->name }}</a>
                                    <span>({{ $parent->children_count }})</span>
                                </div>
                                @endforeach
                            </li>
                            {{-- <li>
                                <div class="categories-item">
                                    <a href="#" class="text-dark"><i class="fas fa-apple-alt text-secondary me-2"></i>
                                        Electronics & Computer</a>
                                    <span>(5)</span>
                                </div>
                            </li>
                            <li>
                                <div class="categories-item">
                                    <a href="#" class="text-dark"><i
                                            class="fas fa-apple-alt text-secondary me-2"></i>Laptops & Desktops</a>
                                    <span>(2)</span>
                                </div>
                            </li>
                            <li>
                                <div class="categories-item">
                                    <a href="#" class="text-dark"><i
                                            class="fas fa-apple-alt text-secondary me-2"></i>Mobiles & Tablets</a>
                                    <span>(8)</span>
                                </div>
                            </li>
                            <li>
                                <div class="categories-item">
                                    <a href="#" class="text-dark"><i
                                            class="fas fa-apple-alt text-secondary me-2"></i>SmartPhone & Smart TV</a>
                                    <span>(5)</span>
                                </div>
                            </li> --}}
                        </ul>
                    </div>

                    <livewire:price-slider :maxPrice="$maxProductPrice" />

                <div class="product-color mb-3"> 
                    @if($selectedType)
                        <h4>Select By {{ $selectedType->name }}</h4>
                    @endif

                    <div class="mb-3">
                        @foreach($variationTypes as $type)
                            <a href="{{ request()->fullUrlWithQuery(['type' => $type->id]) }}"
                            class="btn btn-sm {{ optional($selectedType)->id == $type->id ? 'btn-primary' : 'btn-outline-primary' }}">
                                {{ $type->name }}
                            </a>
                        @endforeach
                    </div>

                   <ul class="list-unstyled">
    @foreach($options as $option)
        <li>
            <a href="{{ request()->fullUrlWithQuery(['option' => $option->id]) }}"
               class="sidebar-option-btn {{ request('option') == $option->id ? 'text-primary fw-bold' : 'text-dark' }}"
               data-option-id="{{ $option->id }}">
                <i class="fas fa-apple-alt text-secondary me-2"></i>
                {{ $option->name }}
            </a>
            <span>({{ $option->products_count ?? 0 }})</span>
        </li>
    @endforeach
</ul>

                    
                </div>

                    {{-- <div class="additional-product mb-4">
                        <h4>Additional Products</h4>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-1" name="Categories-1" value="Beverages">
                            <label for="Categories-1" class="text-dark"> Accessories</label>
                        </div>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-2" name="Categories-1" value="Beverages">
                            <label for="Categories-2" class="text-dark"> Electronics & Computer</label>
                        </div>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-3" name="Categories-1" value="Beverages">
                            <label for="Categories-3" class="text-dark"> Laptops & Desktops</label>
                        </div>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-4" name="Categories-1" value="Beverages">
                            <label for="Categories-4" class="text-dark"> Mobiles & Tablets</label>
                        </div>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-5" name="Categories-1" value="Beverages">
                            <label for="Categories-5" class="text-dark"> SmartPhone & Smart TV</label>
                        </div>
                    </div> --}}

                    {{-- <div class="featured-product mb-4">
                        <h4 class="mb-3">Featured products</h4>
                        @foreach ($latestproducts as $latestproduct)
                        <div class="featured-product-item">
                            <div class="rounded me-4" style="width: 100px; height: 100px;">
                                <img src="{{ $product->getFirstMediaUrl('images', 'small') ?: asset('img/product-11.png') }}" class="img-fluid rounded" alt="{{ $product->title }}">
                            </div>
                            <div>
                                <h6 class="mb-2">{{ $product->title }}</h6>
                                <div class="d-flex mb-2">
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="d-flex mb-2">
                                    @php
                                        $price = $product->getPriceForFirstOptions();
                                        $originalPrice = $product->price; // optional if you use base price
                                    @endphp

                                    @if ($originalPrice && $originalPrice > $price)
                                    <h5 class="fw-bold me-2">{{ number_format($originalPrice, 2) }} $</h5>
                                    @endif
                                    <h5 class="text-danger text-decoration-line-through">{{ number_format($price, 2) }} $</h5>
                                </div>
                            </div>
                        </div>
                        @endforeach
                        
                        <div class="featured-product-item">
                            <div class="rounded me-4" style="width: 100px; height: 100px;">
                                <img src="img/product-4.png" class="img-fluid rounded" alt="Image">
                            </div>
                            <div>
                                <h6 class="mb-2">Smart Camera</h6>
                                <div class="d-flex mb-2">
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="d-flex mb-2">
                                    <h5 class="fw-bold me-2">2.99 $</h5>
                                    <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                                </div>
                            </div>
                        </div>
                        <div class="featured-product-item">
                            <div class="rounded me-4" style="width: 100px; height: 100px;">
                                <img src="img/product-5.png" class="img-fluid rounded" alt="Image">
                            </div>
                            <div>
                                <h6 class="mb-2">Camera Leance</h6>
                                <div class="d-flex mb-2">
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star text-secondary"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <div class="d-flex mb-2">
                                    <h5 class="fw-bold me-2">2.99 $</h5>
                                    <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center my-4">
                            <a href="#" class="btn btn-primary px-4 py-3 rounded-pill w-100">Vew More</a>
                        </div>
                    </div> --}}

                    {{-- <a href="#">
                        <div class="position-relative">
                            <img src="img/product-banner-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                            <div class="text-center position-absolute d-flex flex-column align-items-center justify-content-center rounded p-4"
                                style="width: 100%; height: 100%; top: 0; right: 0; background: rgba(242, 139, 0, 0.3);">
                                <h5 class="display-6 text-primary">SALE</h5>
                                <h4 class="text-secondary">Get UP To 50% Off</h4>
                                <a href="#" class="btn btn-primary rounded-pill px-4">Shop Now</a>
                            </div>
                        </div>
                    </a>
                    <div class="product-tags py-4">
                        <h4 class="mb-3">PRODUCT TAGS</h4>
                        <div class="product-tags-items bg-light rounded p-3">
                            <a href="#" class="border rounded py-1 px-2 mb-2">New</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">brand</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">black</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">white</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">tablats</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">phone</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">camera</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">drone</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">talevision</a>
                            <a href="#" class="border rounded py-1 px-2 mb-2">slaes</a>
                        </div>
                    </div> --}}

                </div>
                <div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="rounded mb-4 position-relative" style="overflow: hidden;width:100%;height:250px">
                        <img src="img/product-banner-3.jpg" class="img-fluid rounded w-100" style="height: 100%;position: absolute;"
                            alt="Image">
                        <div class="position-absolute rounded d-flex flex-column align-items-center justify-content-center text-center"
                            style="width: 100%; height: 250px; top: 0; left: 0; background: rgba(242, 139, 0, 0.3);">
                            <h4 class="display-5 text-primary">SALE</h4>
                            <h3 class="display-4 text-white mb-4">Get UP To 50% Off</h3>
                            <a href="#" class="btn btn-primary rounded-pill">Shop Now</a>
                        </div>
                    </div>
                    <div class="row g-4 mb-4">
                        <form role="search" action="{{ route('products.indexfront') }}" method="get">
                        <div class="col-xl-7">
                            <div class="input-group w-100 mx-auto d-flex">
                                <input type="search" class="form-control p-3" placeholder="keywords"
                                    aria-describedby="search-icon-1">
                                <span id="search-icon-1" class="input-group-text p-3"><i
                                        class="fa fa-search"></i></span>
                            </div>
                        </div>
                        </form>
                        {{-- <div class="col-xl-3 text-end">
                            <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between">
                                <label for="electronics">Sort By:</label>
                                <select id="electronics" name="electronicslist"
                                    class="border-0 form-select-sm bg-light me-3" form="electronicsform">
                                    <option value="volvo">Default Sorting</option>
                                    <option value="volv">Nothing</option>
                                    <option value="sab">Popularity</option>
                                    <option value="saab">Newness</option>
                                    <option value="opel">Average Rating</option>
                                    <option value="audio">Low to high</option>
                                    <option value="audi">High to low</option>
                                </select>
                            </div>
                        </div> --}}
                        {{-- <div class="col-lg-4 col-xl-2">
                            <ul class="nav nav-pills d-inline-flex text-center py-2 px-2 rounded bg-light mb-4">
                                <li class="nav-item me-4">
                                    <a class="bg-light" data-bs-toggle="pill" href="#tab-5">
                                        <i class="fas fa-th fa-3x text-primary"></i>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="bg-light" data-bs-toggle="pill" href="#tab-6">
                                        <i class="fas fa-bars fa-3x text-primary"></i>
                                    </a>
                                </li>
                            </ul>
                        </div> --}}
                    </div>

                    <div class="tab-content">

                        <div id="tab-5" class="tab-pane fade show p-0 active">
                            
                            <div class="row g-4 product">
                                @forelse($products as $product)

                                @php
                                    $optionId = request('option') ? (int) request('option') : null;
                                    $matchedVariation = $product->getMatchedVariation($optionId ? [$optionId] : null);
                                    $image = $product->getImageForOptions($matchedVariation?->variation_type_option_ids ?? []);
                                @endphp

                                <div class="col-lg-4" id="product-card-{{ $product->id }}">

                                <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="product-item-inner border rounded">
                                        <div class="product-item-inner-item">

                                        <img id="product-img-{{ $product->id }}"
                                        src="{{ $image ?: $product->getFirstMediaUrl('images') ?: asset('img/product-11.png') }}"
                                        class="img-fluid w-100 rounded-top"
                                        alt="{{ $product->title }}">
                                        

                                            <div @class([
                                                'product-new',
                                                'd-none' => !$product->hasDiscount()
                                            ])>
                                                -{{ $product->discountPercent() }}%
                                            </div>
                                            {{-- @if (!$product->offer_price) d-none @endif ">-{{ calculateDiscountPercent($product->price, $product->offer_price) }}% --}}
                                            <div class="product-details">
                                                <a href="{{route('product-detail', $product->slug)}}"><i class="fa fa-eye fa-1x"></i></a>
                                            </div>
                                        </div>
                                        <div class="text-center rounded-bottom p-4">
                                            <a href="{{route('product-detail', $product->slug)}}" class="d-block mb-2">{{ $product->category->name ?? 'No Category' }}</a>
                                            <a href="{{route('product-detail', $product->slug)}}" class="d-block h4">{{ $product->title }} <br> </a>
                                            
                                            @if(empty(request('option')) && $product->originalPrice())
                                                <del class="me-2 fs-5">
                                                    ${{ number_format($product->originalPrice(), 2) }}
                                                </del>
                                            @endif

                                            <span id="product-price-{{ $product->id }}" class="text-primary fs-5">
                                                ${{ number_format($matchedVariation->price ?? $product->finalPrice(), 2) }}
                                            </span>

                                            
                                </div>
                                    </div>
                                    <div
                                        class="product-item-add border border-top-0 rounded-bottom  text-center p-4 pt-0">
                                        <a href="javascript:;" data-id="{{ $product->id }}"
                                            class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4 add-cart"><i
                                                class="fas fa-shopping-cart me-2"></i> <span id="cart-btn-{{ $product->id }}">{{ __('Add to cart') }}</span>
                                            </a>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= round($product->average_rating) ? 'text-primary' : 'text-muted' }}"></i>
                                                @endfor
                                            </div>
                                            <div class="d-flex">
                                                {{-- <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-random"></i></i></a> --}}
                                                <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                    

                                {{-- <livewire:shop-products /> --}}
                                </div>
                                @empty
                                <p>No products found</p>
                            @endforelse
                                {{-- <div class="col-lg-4">
                                    <div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
                                        <div class="product-item-inner border rounded">
                                            <div class="product-item-inner-item">
                                                <img src="img/product-3.png" class="img-fluid w-100 rounded-top" alt="">
                                                <div class="product-new">New</div>
                                                <div class="product-details">
                                                    <a href="#"><i class="fa fa-eye fa-1x"></i></a>
                                                </div>
                                            </div>
                                            <div class="text-center rounded-bottom p-4">
                                                <a href="#" class="d-block mb-2">SmartPhone</a>
                                                <a href="#" class="d-block h4">Apple iPad Mini <br> G2356</a>
                                                <del class="me-2 fs-5">$1,250.00</del>
                                                <span class="text-primary fs-5">$1,050.00</span>
                                            </div>
                                        </div>
                                        <div
                                            class="product-item-add border border-top-0 rounded-bottom  text-center p-4 pt-0">
                                            <a href="#"
                                                class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i
                                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex">
                                                    <i class="fas fa-star text-primary"></i>
                                                    <i class="fas fa-star text-primary"></i>
                                                    <i class="fas fa-star text-primary"></i>
                                                    <i class="fas fa-star text-primary"></i>
                                                    <i class="fas fa-star"></i>
                                                </div>
                                                <div class="d-flex">
                                                    <a href="#"
                                                        class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                                            class="rounded-circle btn-sm-square border"><i
                                                                class="fas fa-random"></i></i></a>
                                                    <a href="#"
                                                        class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                                            class="rounded-circle btn-sm-square border"><i
                                                                class="fas fa-heart"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                --}}
                                @if ($products->hasPages())
                                <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="pagination d-flex justify-content-center mt-5">
                                        {{ $products->links() }}
                                        {{-- <a href="#" class="rounded">&laquo;</a>
                                        <a href="#" class="active rounded">1</a>
                                        <a href="#" class="rounded">2</a>
                                        <a href="#" class="rounded">3</a>
                                        <a href="#" class="rounded">4</a>
                                        <a href="#" class="rounded">5</a>
                                        <a href="#" class="rounded">6</a>
                                        <a href="#" class="rounded">&raquo;</a> --}}
                                    </div>
                                </div>
                                @endif
                            </div>
                            
                        </div>
                        
                        <div id="tab-6" class="products tab-pane fade show p-0">
                            <div class="row g-4 products-mini">
                                @forelse($products as $product)
                                @php
                                    $optionId = request('option') ? (int) request('option') : null;
                                    $matchedVariation = $product->getMatchedVariation($optionId ? [$optionId] : null);
                                    $image = $product->getImageForOptions($matchedVariation?->variation_type_option_ids ?? []);
                                @endphp
                                <div class="col-lg-6" id="product-card-{{ $product->id }}">
                                    <div class="products-mini-item border">
                                        <div class="row g-0">
                                            <div class="col-5">
                                                <div class="products-mini-img border-end h-100">
                                                <img id="product-img-{{ $product->id }}"
                                                src="{{ $image ?: $product->getFirstMediaUrl('images') ?: asset('img/product-11.png') }}"
                                                class="img-fluid w-100 rounded-top"
                                                alt="{{ $product->title }}">
                                                    <div class="products-mini-icon rounded-circle bg-primary">
                                                        <a href="{{route('product-detail', $product->slug)}}"><i class="fa fa-eye fa-1x text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-7">
                                                <div class="products-mini-content p-3">
                                                    <a href="{{route('product-detail', $product->slug)}}" class="d-block mb-2">{{ $product->category->name ?? 'No Category' }}</a>
                                                    <a href="{{route('product-detail', $product->slug)}}" class="d-block h4">{{ $product->title }} <br> </a>
                                                    
                                                    @if(empty(request('option')) && $product->originalPrice())
                                                        <del class="me-2 fs-5">
                                                            ${{ number_format($product->originalPrice(), 2) }}
                                                        </del>
                                                    @endif

                                                    <span id="product-price-{{ $product->id }}" class="text-primary fs-5">
                                                        ${{ number_format($matchedVariation->price ?? $product->finalPrice(), 2) }}
                                                    </span>

                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="products-mini-add border p-3">
                                            <a href="javascript:;" data-id="{{ $product->id }}"
                                                class="btn btn-primary border-secondary rounded-pill py-2 px-4 add-cart"><i
                                                    class="fas fa-shopping-cart me-2"></i> <span id="cart-btn-{{ $product->id }}">{{ __('Add to cart') }}</span>
                                                </a>
                                            <div class="d-flex">
                                                {{-- <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-random"></i></i></a> --}}
                                                <a href="#" data-id="{{ $product->id }}" data-url="{{ route('wishlist.store') }}"
                                                    class="text-primary d-flex align-items-center justify-content-center me-0 btn-wishlist"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-heart"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                    <p>No products found</p>
                                @endforelse
                                {{-- <div class="col-lg-6">
                                    <div class="products-mini-item border">
                                        <div class="row g-0">
                                            <div class="col-5">
                                                <div class="products-mini-img border-end h-100">
                                                    <img src="img/product-4.png" class="img-fluid w-100 h-100"
                                                        alt="Image">
                                                    <div class="products-mini-icon rounded-circle bg-primary">
                                                        <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-7">
                                                <div class="products-mini-content p-3">
                                                    <a href="#" class="d-block mb-2">SmartPhone</a>
                                                    <a href="#" class="d-block h4">Apple iPad Mini <br> G2356</a>
                                                    <del class="me-2 fs-5">$1,250.00</del>
                                                    <span class="text-primary fs-5">$1,050.00</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="products-mini-add border p-3">
                                            <a href="#"
                                                class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                                            <div class="d-flex">
                                                <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-random"></i></i></a>
                                                <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="products-mini-item border">
                                        <div class="row g-0">
                                            <div class="col-5">
                                                <div class="products-mini-img border-end h-100">
                                                    <img src="img/product-16.png" class="img-fluid w-100 h-100"
                                                        alt="Image">
                                                    <div class="products-mini-icon rounded-circle bg-primary">
                                                        <a href="#"><i class="fa fa-eye fa-1x text-white"></i></a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-7">
                                                <div class="products-mini-content p-3">
                                                    <a href="#" class="d-block mb-2">SmartPhone</a>
                                                    <a href="#" class="d-block h4">Apple iPad Mini <br> G2356</a>
                                                    <del class="me-2 fs-5">$1,250.00</del>
                                                    <span class="text-primary fs-5">$1,050.00</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="products-mini-add border p-3">
                                            <a href="#"
                                                class="btn btn-primary border-secondary rounded-pill py-2 px-4"><i
                                                    class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
                                            <div class="d-flex">
                                                <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-3"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-random"></i></i></a>
                                                <a href="#"
                                                    class="text-primary d-flex align-items-center justify-content-center me-0"><span
                                                        class="rounded-circle btn-sm-square border"><i
                                                            class="fas fa-heart"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                @if ($products->hasPages())
                                <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                                    <div class="pagination d-flex justify-content-center mt-5">
                                        {{ $products->links() }}
                                        {{-- <a href="#" class="rounded">&laquo;</a>
                                        <a href="#" class="active rounded">1</a>
                                        <a href="#" class="rounded">2</a>
                                        <a href="#" class="rounded">3</a>
                                        <a href="#" class="rounded">4</a>
                                        <a href="#" class="rounded">5</a>
                                        <a href="#" class="rounded">6</a>
                                        <a href="#" class="rounded">&raquo;</a> --}}
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Shop Page End -->

    <!-- Product Banner Start -->
    {{-- <div class="container-fluid py-5">
        <div class="container pb-5">
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                    <a href="#">
                        <div class="bg-primary rounded position-relative">
                            <img src="img/product-banner.jpg" class="img-fluid w-100 rounded" alt="">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center rounded p-4"
                                style="background: rgba(255, 255, 255, 0.5);">
                                <h3 class="display-5 text-primary">EOS Rebel <br> <span>T7i Kit</span></h3>
                                <p class="fs-4 text-muted">$899.99</p>
                                <a href="#" class="btn btn-primary rounded-pill align-self-start py-2 px-4">Shop Now</a>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                    <a href="#">
                        <div class="text-center bg-primary rounded position-relative">
                            <img src="img/product-banner-2.jpg" class="img-fluid w-100" alt="">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center rounded p-4"
                                style="background: rgba(242, 139, 0, 0.5);">
                                <h2 class="display-2 text-secondary">SALE</h2>
                                <h4 class="display-5 text-white mb-4">Get UP To 50% Off</h4>
                                <a href="#" class="btn btn-secondary rounded-pill align-self-center py-2 px-4">Shop
                                    Now</a>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div> --}}
    <!-- Product Banner End -->

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const products = {!! json_encode($productsJson) !!};

    document.querySelectorAll('.sidebar-option-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            const optionId = parseInt(this.dataset.optionId);

            // Highlight active sidebar link
            document.querySelectorAll('.sidebar-option-btn')
                .forEach(b => b.classList.remove('text-primary', 'fw-bold'));
            this.classList.add('text-primary', 'fw-bold');

            products.forEach(product => {
                const productCard = document.querySelector(`#product-card-${product.id}`);
                const option = product.options.find(o => o.id === optionId);
                const variation = product.variations.find(v => {
                    const ids = Array.isArray(v.option_ids)
                        ? v.option_ids
                        : JSON.parse(v.option_ids);
                    return ids.includes(optionId);
                });

                if (!variation) {
                    // Hide products that don't have this option
                    if (productCard) productCard.style.display = 'none';
                    return;
                }

                // Show and update image
                if (productCard) productCard.style.display = '';
                const imgEl = document.querySelector(`#product-img-${product.id}`);
                if (imgEl && option?.image) {
                    imgEl.src = option.image;
                }

                // Update price
                const priceEl = document.querySelector(`#product-price-${product.id}`);
                if (priceEl) {
                    priceEl.textContent = '$' + parseFloat(variation.price).toFixed(2);
                }
            });

            // Update URL silently
            const url = new URL(window.location.href);
            url.searchParams.set('option', optionId);
            window.history.pushState({}, '', url);
        });
    });
});
</script>
@endpush