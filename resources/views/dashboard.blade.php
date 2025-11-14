@extends('layouts.app1')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <h2>Dashboard</h2>
    <div class="row">
        <!-- Products -->
        <div class="col-md-3">
            <div class="card mb-3" style="background-color: #cfe2ff; color: #084298;">
                <div class="card-body text-center">
                    <h4>{{ $productCount }}</h4>
                    <p>Products</p>
                </div>
            </div>
        </div>

        <!-- Categories -->
        <div class="col-md-3">
            <div class="card mb-3" style="background-color: #d1e7dd; color: #0f5132;">
                <div class="card-body text-center">
                    <h4>{{ $categoryCount }}</h4>
                    <p>Categories</p>
                </div>
            </div>
        </div>

        <!-- Brands -->
        <div class="col-md-3">
            <div class="card mb-3" style="background-color: #fff3cd; color: #664d03;">
                <div class="card-body text-center">
                    <h4>{{ $brandCount }}</h4>
                    <p>Brands</p>
                </div>
            </div>
        </div>

        <!-- Orders -->
        <div class="col-md-3">
            <div class="card mb-3" style="background-color: #f8d7da; color: #842029;">
                <div class="card-body text-center">
                    <h4>{{ $orderCount }}</h4>
                    <p>Orders</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
