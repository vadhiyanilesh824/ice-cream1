@extends('layouts.app')

@section('title', 'Customer Information')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <h3>Customer Information</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cart.customer.save') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="mobile_no">Mobile:</label>
                    <input type="text" name="mobile_no" id="mobile_no" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="first_name">First Name:</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="last_name">Last Name:</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>

                <div class="mb-3">
                    <label for="address">Address:</label>
                    <textarea name="address" id="address" class="form-control" required></textarea>
                </div>

                <button type="submit" class="btn btn-success">Place Order</button>
            </form>

        </div>
    </div>
</div>
@endsection
