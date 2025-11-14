@extends('layouts.app')

@section('content')
<!-- about section start -->
<div class="about_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="about_img">
                    <img src="{{ asset('images/about-img.png') }}">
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
    </div>
</div>
<!-- about section end -->


<!-- cream section start -->
<div class="cream_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="cream_taital">Featured Ice Creams</h1>
                <p class="cream_text">Delicious scoops made just for you.</p>
            </div>
        </div>

        <!-- Products Row 1 -->
        <div class="cream_section_2">
            <div class="row">
                @php
                    $products = [
                        ['id'=>1,'image'=>'img-1.png','name'=>'Strawberry Ice Cream','price'=>10],
                        ['id'=>2,'image'=>'img-2.png','name'=>'Chocolate Ice Cream','price'=>10],
                        ['id'=>3,'image'=>'img-1.png','name'=>'Vanilla Ice Cream','price'=>100],
                    ];
                @endphp

                @foreach($products as $product)
                <div class="col-md-4">
                    <div class="cream_box">
                        <div class="cream_img">
                            <img src="{{ asset('images/'.$product['image']) }}">
                        </div>
                        <div class="price_text">₹{{ $product['price'] }}</div>
                        <h6 class="strawberry_text">{{ $product['name'] }}</h6>

                        <!-- Add to Cart Form -->
                        <div class="cart_bt">
                            <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Products Row 2 -->
        <div class="cream_section_2">
            <div class="row">
                @php
                    $products2 = [
                        ['id'=>4,'image'=>'img-3.png','name'=>'Mango Delight','price'=>150],
                        ['id'=>5,'image'=>'img-4.png','name'=>'Blueberry Swirl','price'=>90],
                        ['id'=>6,'image'=>'img-5.png','name'=>'Butterscotch Crunch','price'=>140],
                    ];
                @endphp

                @foreach($products2 as $product)
                <div class="col-md-4">
                    <div class="cream_box">
                        <div class="cream_img">
                            <img src="{{ asset('images/'.$product['image']) }}">
                        </div>
                        <div class="price_text">₹{{ $product['price'] }}</div>
                        <h6 class="strawberry_text">{{ $product['name'] }}</h6>

                        <!-- Add to Cart Form -->
                        <div class="cart_bt">
                            <form action="{{ route('cart.add', $product['id']) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="seemore_bt">
            <a href="{{ route('icecream') }}">See More</a>
        </div>
    </div>
</div>
<!-- cream section end -->

<!-- services section start -->
<div class="services_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="services_taital">Our Services</h1>
                <p class="services_text">Best quality ice creams and quick service at your doorstep.</p>
            </div>
        </div>
        <div class="services_section_2">
            <div class="row">
                <div class="col-md-4">
                    <div class="services_box">
                        <h5 class="tasty_text">
                            <span class="icon_img"><img src="{{ asset('images/icon-1.png') }}"></span>
                            Cookies Ice Cream
                        </h5>
                        <p class="lorem_text">Delicious cookie-flavored ice cream for all ages.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services_box">
                        <h5 class="tasty_text">
                            <span class="icon_img"><img src="{{ asset('images/icon-2.png') }}"></span>
                            Sundae Specials
                        </h5>
                        <p class="lorem_text">Enjoy our special sundaes with extra toppings.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="services_box">
                        <h5 class="tasty_text">
                            <span class="icon_img"><img src="{{ asset('images/icon-1.png') }}"></span>
                            Family Packs
                        </h5>
                        <p class="lorem_text">Perfect packs for sharing with your loved ones.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="seemore_bt">
            <a href="{{ route('services') }}">Read More</a>
        </div>
    </div>
</div>
<!-- services section end -->

<!-- testimonial section start -->
<div class="testimonial_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="testimonial_taital">What Our Clients Say</h1>
            </div>
        </div>

        <div id="testimonial_slider" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">

                <!-- First Testimonial -->
                <div class="carousel-item active text-center">
                    <p class="testimonial_text">"Best ice cream experience ever! Fresh and tasty flavors."</p>
                    <h4 class="client_name">Ankit Mehta</h4>
                    <div class="client_img">
                        <img src="{{ asset('images/client-img.png') }}" class="rounded-circle" style="height:80px; width:80px;">
                    </div>
                </div>

                <!-- Second Testimonial -->
                <div class="carousel-item text-center">
                    <p class="testimonial_text">"Ice cream quality is very good, service fast aur staff friendly hai."</p>
                    <h4 class="client_name">Rahul Sharma</h4>
                    <div class="client_img">
                        <img src="{{ asset('images/people1.jpg') }}" class="rounded-circle" style="height:80px; width:80px;">
                    </div>
                </div>

                <!-- Third Testimonial -->
                <div class="carousel-item text-center">
                    <p class="testimonial_text">"Bahut hi tasty flavors mile aur packaging bhi best thi."</p>
                    <h4 class="client_name">Priya Patel</h4>
                    <div class="client_img">
                        <img src="{{ asset('images/people2.jpg') }}" class="rounded-circle" style="height:80px; width:80px;">
                    </div>
                </div>
            </div>

            <a class="carousel-control-prev" href="#testimonial_slider" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>

            <!-- Right Arrow -->
            <a class="carousel-control-next" href="#testimonial_slider" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>
    </div>
</div>
<!-- testimonial section end -->

@endsection
