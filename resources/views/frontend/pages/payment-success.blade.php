@extends('frontend.layouts.master')

@section('content')

<!--============================
        PAYMENT PAGE START
    ==============================-->
    <section id="wsus__cart_view">
    <div class="container">
        <div class="wsus__pay_info_area">
            <div class="row justify-content-center text-center py-5">
                <div class="col-md-6">
                    <i class="fas fa-check-circle text-success" style="font-size: 80px;"></i>
                    <h1 class="text-success mt-3">Order Placed Successfully!</h1>
                    <p class="text-muted mt-2">Thank you for your order. We'll process it shortly.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary mt-3 px-4 py-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    </div>
</section>
    <!--============================
        PAYMENT PAGE END
    ==============================-->

@endsection