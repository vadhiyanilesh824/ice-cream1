@extends('layouts.app1')

@section('content')
<div class="container-fluid mt-3">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-primary text-white">
                    <h4 class="mb-0">Product Details</h4>
                    <a href="{{ url('product') }}" class="btn btn-danger btn-sm">Back</a>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label><strong>Name:</strong></label>
                        <p>{{ $product->name }}</p>
                    </div>

                    <div class="mb-3">
                        <label><strong>Product Image:</strong></label>
                        <p>
                            @if ($product->image)
                                <img src="{{ asset('uploads/product/' . $product->image) }}" alt="Product Image" width="150">
                            @else
                                <span class="text-muted">No image available</span>
                            @endif
                        </p>
                    </div>

                    <div class="mb-3">
                        <label><strong>Price:</strong></label>
                        <p>₹{{ number_format($product->price, 2) }}</p>
                    </div>

                    <div class="mb-3">
                        <label><strong>Category:</strong></label>
                        <p>{{ optional($product->category)->name ?? 'N/A' }}</p>
                    </div>

                    <div class="mb-3">
                        <label><strong>Brand:</strong></label>
                        <p>{{ optional($product->brand)->name ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
