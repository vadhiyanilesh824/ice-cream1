@extends('layouts.app1')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <!-- Header -->
                <div class="card-header">
                    <h4>Edit Product
                        <a href="{{ url('product.index') }}" class="btn btn-danger float-end">Back</a>
                    </h4>
                </div>

                <!-- Form Start -->
                <div class="card-body">
                    <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-3">
                            <label><strong>Name</strong></label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Image -->
                        <div class="mb-3">
                            <label><strong>Product Image</strong></label>
                            <input type="file" name="image" class="form-control" />
                            @if ($product->image)
                                <img src="{{ asset('uploads/product/' . $product->image) }}" width="100px" class="mt-2" />
                            @endif
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div class="mb-3">
                            <label><strong>Price</strong></label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="form-control" />
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label><strong>Category</strong></label>
                            <select name="category_id" class="form-control">
                                <option value="">-- Select Category --</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Brand -->
                        <div class="mb-3">
                            <label><strong>Brand</strong></label>
                            <select name="brand_id" class="form-control"> 
                                <option value="">-- Select Brand --</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('brand_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">Update Product</button>
                        </div>
                    </form>
                </div>
                <!-- Form End -->
            </div>
        </div>
    </div>
</div>
@endsection
