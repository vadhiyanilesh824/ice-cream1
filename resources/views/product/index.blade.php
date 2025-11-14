@extends('layouts.app1')

@section('content')
    <div class="container mt-4">
        <h3>Products</h3>

        {{-- Product List Card --}}
        <div class="card shadow-sm border-1">
            <div
                class="card-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center bg-primary text-white">
                <h4 class="mb-2 mb-md-0">Product List</h4>
                <a href="{{ route('product.create') }}" class="btn btn-light btn-sm mt-2 mt-md-0">
                    <i class="bi bi-plus-circle"></i> Add Product
                </a>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Product Image</th>
                                <th>Price</th>
                                <th>Category</th>
                                <th>Brand</th>
                                <th style="min-width: 220px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td class="text-center">
                                        @if ($product->image)
                                            <img src="{{ asset('uploads/product/' . $product->image) }}" width="70"
                                                height="70" alt="Product Image">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                    <td>{{ $product->brand->name ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
                                            <a href="{{ route('product.show', $product->id) }}"
                                                class="btn btn-info btn-sm">Show</a>
                                            <a href="{{ route('product.edit', $product->id) }}"
                                                class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?')" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
