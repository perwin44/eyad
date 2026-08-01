@extends('frontend.layouts.master')

@section('content')


    <!-- Navbar & Hero Start -->
    @include('frontend.home.sections.navbar')
    <!-- Navbar & Hero End -->

    <!-- Carousel Start -->
    @include('frontend.home.sections.carousel')
    <!-- Carousel End -->

    <!-- Searvices Start -->
    @include('frontend.home.sections.services')
    <!-- Searvices End -->
    
    <!-- Products Offer Start -->
    @include('frontend.home.sections.products')
    <!-- Products Offer End -->


    <!-- Our Products Start -->
    @include('frontend.home.sections.ourproducts')
    <!-- Our Products End -->

    <!-- Product Banner Start -->
    @include('frontend.home.sections.productbanner')
    <!-- Product Banner End -->

    <!-- Product List Start -->
    @include('frontend.home.sections.productlist')
    <!-- Product List End -->

    <!-- Bestseller Products Start -->
    @include('frontend.home.sections.bestsellerproducts')
    <!-- Bestseller Products End -->



@endsection