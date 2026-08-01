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