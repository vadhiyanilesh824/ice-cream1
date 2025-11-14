@extends('layouts.app')

@section('title', 'Ice Cream Blog')

@section('content')
<!-- blog section start -->
<div class="cream_section layout_padding">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="cream_taital">Our Ice Cream Blog</h1>
                <p class="cream_text">Latest news, stories and updates about our ice creams.</p>
            </div>
        </div>

        <div class="cream_section_2">
            <div class="row">
                <div class="col-md-6">
                    <div class="box_main">
                        <div class="image_4">
                            <img src="{{ asset('images/img-4.png') }}" alt="Ice Cream Flavors">
                        </div>
                        <h4 class="text-center">Top 5 Summer Ice Cream Flavors</h4>
                        <p>Discover the most loved ice cream flavors to keep you cool this summer season.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="box_main">
                        <div class="image_4">
                            <img src="{{ asset('images/img-5.png') }}" alt="Homemade Ice Cream">
                        </div>
                        <h4 class="text-center">How We Make Fresh Ice Cream Daily</h4>
                        <p>Learn how we prepare delicious ice creams with fresh milk and natural ingredients.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="cream_section_2">
            <div class="row">
                <div class="col-md-6">
                    <div class="box_main">
                        <div class="image_4">
                            <img src="{{ asset('images/img-3.png') }}" alt="Kids Ice Cream">
                        </div>
                        <h4 class="text-center">Fun Ice Cream Ideas for Kids</h4>
                        <p>Exciting shapes, colors and toppings that make ice cream extra fun for children.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="box_main">
                        <div class="image_4">
                            <img src="{{ asset('images/img-2.png') }}" alt="Ice Cream Shop">
                        </div>
                        <h4 class="text-center">Why People Love Ice Cream World</h4>
                        <p>Read customer stories and reviews about their favorite ice cream experiences with us.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- blog section end -->
@endsection
