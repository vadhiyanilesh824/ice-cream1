@extends('layouts.app')

@section('title', __('services.title'))

@section('content')
    <!-- services section start -->
    <div class="services_section layout_padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1 style="font-size:40px; font-weight:bold; color:#373736;text-align:center; ">
                        Our Special Ice Cream Services
                    </h1>
                    <p class="services_text">
                        We don’t just make ice creams, we create happiness in every scoop.
                        From unique flavors to fresh ingredients, our services are crafted to give you a delightful
                        experience.
                    </p>
                </div>
            </div>

            <!-- First Row -->
            <div class="services_section_2">
                <div class="row">
                    <div class="col-md-4">
                        <div class="services_box">
                            <h5 class="tasty_text">
                                <span class="icon_img"><img src="{{ asset('images/icon-1.png') }}"></span>
                                Cookies & Cream Delight
                            </h5>
                            <p class="lorem_text">
                                Enjoy our premium cookies blended with smooth vanilla ice cream.
                                A crunchy and creamy combination that melts in your mouth.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="services_box">
                            <h5 class="tasty_text">
                                <span class="icon_img"><img src="{{ asset('images/icon-2.png') }}"></span>
                                Fresh Fruit Scoops
                            </h5>
                            <p class="lorem_text">
                                Made from real seasonal fruits, our fruit ice creams are refreshing,
                                healthy, and packed with natural flavors.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="services_box">
                            <h5 class="tasty_text">
                                <span class="icon_img"><img src="{{ asset('images/icon-1.png') }}"></span>
                                Custom Sundaes
                            </h5>
                            <p class="lorem_text">
                                Build your own sundae with toppings like chocolate syrup,
                                caramel, nuts, and fresh fruits – just the way you like it.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Second Row -->
            <div class="services_section_2">
                <div class="row">
                    <div class="col-md-4">
                        <div class="services_box">
                            <h5 class="tasty_text">
                                <span class="icon_img"><img src="{{ asset('images/icon-3.png') }}"></span>
                                Ice Cream Cakes
                            </h5>
                            <p class="lorem_text">
                                Celebrate your special moments with our delicious ice cream cakes.
                                Perfect for birthdays, parties, and anniversaries.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="services_box">
                            <h5 class="tasty_text">
                                <span class="icon_img"><img src="{{ asset('images/icon-4.png') }}"></span>
                                Premium Milkshakes
                            </h5>
                            <p class="lorem_text">
                                Thick, creamy, and flavorful milkshakes made from our signature ice creams.
                                A perfect treat to beat the heat.
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="services_box">
                            <h5 class="tasty_text">
                                <span class="icon_img"><img src="{{ asset('images/icon-2.png') }}"></span>
                                Party & Catering Service
                            </h5>
                            <p class="lorem_text">
                                Hosting an event? Let us bring the joy of ice cream to your party with our
                                customized catering and live ice cream counters.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- services section end -->
@endsection
