@extends('layouts.app')

@section('title', 'My Cart')

@section('content')
<div class="container mt-4">

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <h2>My Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price (₹)</th>
                    <th>Qty</th>
                    <th>Total (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $grandTotal = 0; @endphp
                @foreach(session('cart') as $id => $item)
                    @php
                        $total = $item['price'] * $item['qty'];
                        $grandTotal += $total;
                    @endphp
                    <tr>
                        <td><img src="{{ asset('uploads/product/'.$item['image']) }}" width="60" height="60" class="img-thumbnail"></td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['price'] }}</td>
                        <td>{{ $item['qty'] }}</td>
                        <td>{{ $total }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                    <td><strong>{{ $grandTotal }}</strong></td>
                </tr>
            </tbody>
        </table>

        <a href="{{ route('cart.customer') }}" class="btn btn-secondary">Continue Shopping</a>
    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection
