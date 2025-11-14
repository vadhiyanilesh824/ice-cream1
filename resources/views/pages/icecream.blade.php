@extends('layouts.app')

@section('title', 'Ice Cream')

@section('content')
    <!-- Filter Form Start -->
    <div class="container mt-3">
        <form method="GET" action="{{ route('icecream') }}" class="row g-4 align-items-end">
            <!-- Category Select -->
            <div class="col-md-4">
                <label class="form-label fw-bold fs-5 text-dark mt-2">Category</label>
                <select name="category_id" class="form-select form-select-lg py-2 fw-bold text-dark">
                    <option value="" class="fw-bold">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" class="fw-bold" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Brand Select -->
            <div class="col-md-4">
                <label class="form-label fw-bold fs-5 text-dark mt-2">Brand</label>
                <select name="brand_id" class="form-select form-select-lg py-2 fw-bold text-dark">
                    <option value="" class="fw-bold">All Brands</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" class="fw-bold" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Apply Button -->
            <div class="col-md-4 d-flex justify-content-center justify-content-md-start">
                <button type="submit" class="btn btn-primary btn-lg px-4 py-2 fw-bold">
                    Apply Filter
                </button>
            </div>
        </form>
    </div>
    <!-- Filter Form End -->

    <!-- Cream Section Start -->
    <div class="cream_section layout_padding">
        <div class="container">
            <!-- Heading -->
            <div class="row mb-4">
                <div class="col-md-12 text-center">
                    <h1 class="cream_taital fw-bold text-dark">Our Featured Ice Creams</h1>
                    <p class="cream_text fs-5 text-secondary">Enjoy our wide variety of delicious ice creams made with love.</p>
                </div>
            </div>

            <!-- Products -->
            <div class="cream_section_2">
                <div class="row">
                    @foreach ($products as $product)
                        <div class="col-md-4 mb-4">
                            <div class="cream_box shadow-sm rounded p-3 d-flex flex-column justify-content-between align-items-center" style="height: 420px; transition: transform 0.3s;">

                                <!-- Image -->
                                @if ($product->image)
                                    <img src="{{ asset('uploads/product/' . $product->image) }}" class="card-img-top"
                                        alt="{{ $product->name }}" style="height: 180px; object-fit: contain;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif

                                <!-- Info -->
                                <div class="text-center mt-3">
                                    <div class="price_text fw-bold fs-5 text-success">₹{{ $product->price }}</div>
                                    <h6 class="strawberry_text fw-semibold mt-2 text-dark">{{ $product->name }}</h6>

                                    <!-- Add to Cart Button -->
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success mt-2">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if ($products->isEmpty())
                        <div class="col-12">
                            <p class="text-center fw-bold text-danger fs-5">No products found for selected filters.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pagination -->
            <div class="row mt-4">
                <div class="col-12 d-flex justify-content-center">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
    <!-- Cream Section End -->
@endsection
