@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container mt-4">
    <h3>Order Details</h3>

    <table class="table table-bordered">
        <tr>
            <th>Order No:</th>
            <td>{{ $order->order_no }}</td>
        </tr>
        <tr>
            <th>Order Date:</th>
            <td>{{ $order->order_date }}</td>
        </tr>
        <tr>
            <th>Status:</th>
            <td>{{ $order->status }}</td>
        </tr>
        <tr>
            <th>Total Amount:</th>
            <td>₹ {{ $order->total_amount }}</td>
        </tr>
    </table>

    <h4>Customer Details</h4>
    <table class="table table-bordered">
        <tr>
            <th>Name:</th>
            <td>{{ $order->customer->first_name }} {{ $order->customer->last_name }}</td>
        </tr>
        <tr>
            <th>Mobile:</th>
            <td>{{ $order->customer->mobile_no }}</td>
        </tr>
        <tr>
            <th>Email:</th>
            <td>{{ $order->customer->email }}</td>
        </tr>
        <tr>
            <th>Address:</th>
            <td>{{ $order->customer->address }}</td>
        </tr>
    </table>

    <a href="{{ route('cart.index') }}" class="btn btn-primary">Back to Cart</a>
</div>
@endsection
