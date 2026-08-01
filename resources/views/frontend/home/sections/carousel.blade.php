<div class="container-fluid carousel bg-light px-0">
        <div class="row g-0 justify-content-end">
            <div class="col-12 col-lg-7 col-xl-9">
                <div class="header-carousel owl-carousel bg-light py-5">
                    @foreach($carousals as $carousal)
                    <div class="row g-0 header-carousel-item align-items-center">
                        <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                            <img src="{{ $carousal->getFirstMediaUrl('image') }}" class="img-fluid w-100" alt="Image">
                        </div>
                        <div class="col-xl-6 carousel-content p-4">
                            <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight" data-wow-delay="0.1s"
                                style="letter-spacing: 3px;">{{ $carousal->title }}</h4>
                            <h1 class="display-3 text-capitalize mb-4 wow fadeInRight" data-wow-delay="0.3s">{{ $carousal->text }}</h1>
                            <p class="text-dark wow fadeInRight" data-wow-delay="0.5s">{!! $carousal->description !!}</p>
                            <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight" data-wow-delay="0.7s"
                                href="{{ route('products.indexfront') }}">Shop Now</a>
                        </div>
                    </div>
                    @endforeach
                    {{-- <div class="row g-0 header-carousel-item align-items-center">
                        <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                            <img src="img/carousel-2.png" class="img-fluid w-100" alt="Image">
                        </div>
                        <div class="col-xl-6 carousel-content p-4">
                            <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight" data-wow-delay="0.1s"
                                style="letter-spacing: 3px;">Save Up To A $200</h4>
                            <h1 class="display-3 text-capitalize mb-4 wow fadeInRight" data-wow-delay="0.3s">On Selected
                                Laptops & Desktop Or Smartphone</h1>
                            <p class="text-dark wow fadeInRight" data-wow-delay="0.5s">Terms and Condition Apply</p>
                            <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight" data-wow-delay="0.7s"
                                href="#">Shop Now</a>
                        </div>
                    </div> --}}
                </div>
            </div>
            @foreach($cards as $card)
            <div class="col-12 col-lg-5 col-xl-3 wow fadeInRight" data-wow-delay="0.1s">
                <div class="carousel-header-banner h-100">
                    <img src="{{ $card->getFirstMediaUrl('image') }}" class="img-fluid w-100 h-100" style="object-fit: cover;" alt="Image">
                    <div class="carousel-banner-offer">
                        <p class="bg-primary text-white rounded fs-5 py-2 px-4 mb-0 me-3">Save ${{ $card->discount }}</p>
                        <p class="text-primary fs-5 fw-bold mb-0">Special Offer</p>
                    </div>
                    <div class="carousel-banner">
                        <div class="carousel-banner-content text-center p-4">
                            <a href="#" class="d-block mb-2">{{ $card->title }}</a>
                            <a href="#" class="d-block text-white fs-3">{{ $card->type }} <br> </a>
                            <del class="me-2 text-white fs-5">${{ $card->price }}</del>
                            <span class="text-primary fs-5">${{ $card->offer_price }}</span>
                        </div>
                        <a href="javascript:;" 
                        data-id="{{ $card->id }}"
                        class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-primary add-cart {{ $card->quantity > 0 ? '' : 'disabled' }}">
                            <i class="fa fa-shopping-bag me-2 text-white"></i>
                            <span id="cart-btn-{{ $card->id }}">
                                {{ $card->quantity > 0 ? 'Add to cart' : 'Out of stock' }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>