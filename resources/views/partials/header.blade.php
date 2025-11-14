<!-- header section start -->
<div class="header_section">
    <!-- Navbar background -->
    <div class="header_bg">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light bg-light position-relative" style="z-index:9999;">

                <!-- Logo -->
                <a class="navbar-brand mx-auto" href="{{ route('home') }}">
                    <img src="{{ asset('images/logo1.jpg') }}" alt="Logo" style="height:80px; width:auto;">
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu -->
                <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
                    <ul class="navbar-nav align-items-center text-center">
                        <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('about') }}">About</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('icecream') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('icecream') }}">Ice Cream</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('services') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('services') }}">Services</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('blog') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('blog') }}">Blog</a>
                        </li>
                        <li class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('contact') }}">Contact</a>
                        </li>

                        <!-- Cart Icon -->
                        <li class="nav-item ms-3">
                            <a href="{{ route('cart.index') }}" class="nav-link position-relative">
                                <i class="bi bi-cart" style="font-size:22px;"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ session('cart') ? count(session('cart')) : 0 }}
                                </span>
                            </a>
                        </li>

                        <!-- Admin / Login -->
                        <li class="nav-item ms-3">
                            <a href="{{ route('login') }}">
                                <img src="{{ asset('images/admin.jpg') }}" alt="Admin" class="rounded-circle border border-2 border-dark" width="45" height="45">
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>

    <!-- Banner only on home page -->
    @if (request()->routeIs('home'))
        <div class="banner_section layout_padding text-center" style="position: relative; z-index:1;">
            <div class="container">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">

                    <!-- Indicators -->
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0"
                            class="active" aria-current="true" aria-label="Slide 1">01</button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                            aria-label="Slide 2">02</button>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                            aria-label="Slide 3">03</button>
                    </div>

                    <!-- Slides -->
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <div class="row justify-content-center align-items-center text-center">
                                <div class="col-sm-6">
                                    <h1 class="banner_taital">Delicious Ice Creams</h1>
                                    <p class="banner_text">Taste the joy of creamy and fresh ice creams made with love.</p>
                                </div>
                                <div class="col-sm-6 d-flex justify-content-center">
                                    <img src="{{ asset('images/banner-img.png') }}" alt="Banner" class="img-fluid">
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="row justify-content-center align-items-center text-center">
                                <div class="col-sm-6">
                                    <h1 class="banner_taital">Fresh & Natural</h1>
                                    <p class="banner_text">Enjoy our ice creams made from fresh milk and natural ingredients.</p>
                                    <a href="{{ route('icecream') }}" class="btn btn-primary mt-2">Order Now</a>
                                </div>
                                <div class="col-sm-6 d-flex justify-content-center">
                                    <img src="{{ asset('images/banner-img.png') }}" alt="Banner" class="img-fluid">
                                </div>
                            </div>
                        </div>

                        <div class="carousel-item">
                            <div class="row justify-content-center align-items-center text-center">
                                <div class="col-sm-6">
                                    <h1 class="banner_taital">Flavorful Delight</h1>
                                    <p class="banner_text">From classics to exotic flavors, find your perfect scoop today!</p>
                                    <a href="{{ route('icecream') }}" class="btn btn-primary mt-2">Order Now</a>
                                </div>
                                <div class="col-sm-6 d-flex justify-content-center">
                                    <img src="{{ asset('images/banner-img.png') }}" alt="Banner" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div> <!-- carousel-inner -->
                </div> <!-- carousel -->
            </div> <!-- container -->
        </div> <!-- banner_section -->
    @endif
</div>
<!-- header section end -->

<!-- Additional CSS for clickable links -->
<style>
.header_section .navbar {
    position: relative;
    z-index: 9999; /* Navbar above all */
}
.banner_section {
    position: relative;
    z-index: 1; /* Carousel behind navbar */
}
.navbar-nav .nav-link {
    position: relative;
    z-index: 10000; /* Ensure links clickable */
}
</style>
