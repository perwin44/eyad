

<div class="product-item rounded wow fadeInUp" data-wow-delay="0.1s">
    <div class="product-item-inner border rounded">
        <div class="product-item-inner-item">

            <img src="{{ $product->getFirstMediaUrl('images', 'small') ?: asset('img/product-11.png') }}"
            class="img-fluid w-100 rounded-top" alt="{{ $product->title }}">

            <div class="product-new">New</div>
            <div class="product-details">
                <a href="#"><i class="fa fa-eye fa-1x"></i></a>
            </div>
        </div>
        <div class="text-center rounded-bottom p-4">
            <a href="#" class="d-block mb-2">{{ $product->category->name ?? 'No Category' }}</a>
            <a href="#" class="d-block h4">{{ $product->title }} <br> </a>
                @php
                    $price = $product->getPriceForFirstOptions();
                    $originalPrice = $product->price; // optional if you use base price
                @endphp

                @if ($originalPrice && $originalPrice > $price)
                    <del class="me-2 fs-5">${{ number_format($originalPrice, 2) }}</del>
                @endif

                <span class="text-primary fs-5">
                    ${{ number_format($price, 2) }}
                </span>
        </div>
    </div>
    <div
        class="product-item-add border border-top-0 rounded-bottom  text-center p-4 pt-0">
        <a href="#"
            class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4"><i
                class="fas fa-shopping-cart me-2"></i> Add To Cart</a>
        <div class="d-flex justify-content-between align-items-center">
            {{-- <div class="d-flex">
                    @php
                        $rating = round($product->reviews_avg_rating ?? 4); // fallback
                    @endphp

                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star {{ $i <= $rating ? 'text-primary' : '' }}"></i>
                    @endfor
                </div> --}}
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