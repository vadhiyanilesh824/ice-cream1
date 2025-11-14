@extends('layouts.app')

@section('title', 'About Us - Ice Cream World')

@section('content')
<!-- about section start -->
<div class="about_section layout_padding">
    <div class="container">

        <!-- First Row -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <div class="about_img">
                    <img src="{{ asset('images/about-img.png') }}" class="img-fluid about-fixed-img" alt="Ice Cream Factory">
                </div>
            </div>
            <div class="col-md-6">
                <h1 class="about_taital">About Our Ice Cream</h1>
                <p class="about_text">
                    At <b>Ice Cream World</b>, we believe happiness starts with a scoop!
                    Our ice creams are made from fresh milk, natural ingredients, and a touch of love.
                    From creamy classics like Vanilla & Chocolate to exciting new flavors like
                    Mango Delight and Blueberry Swirl – we have something for everyone.
                </p>
            </div>
        </div>

        <!-- Second Row (image right, text left) -->
        <div class="row align-items-center">
            <div class="col-md-6 order-md-2">
                <div class="about_img">
                    <img src="{{ asset('images/ice4.webp') }}" class="img-fluid about-fixed-img" alt="Delicious Ice Cream">
                </div>
            </div>
            <div class="col-md-6 order-md-1">
                <h1 class="about_taital">Our Promise</h1>
                <p class="about_text">
                    Every scoop we serve is crafted with care.
                    We use <b>100% natural flavors</b>, avoid artificial colors,
                    and ensure the perfect balance of taste and quality.
                    Whether you enjoy cones, sundaes, or family tubs,
                    our ice cream brings joy to every occasion –
                    from birthdays to simple evening treats!
                </p>
            </div>
        </div>

    </div>
</div>
<!-- about section end -->
@endsection
