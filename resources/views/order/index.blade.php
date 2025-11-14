@extends('layouts.app1')

@section('title', 'All Orders')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-3">All Orders</h2>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>Customer Detail</th>
                                <th>Order No</th>
                                <th>Order Date</th>
                                <th>Total Amount</th>
                                <th>Detail</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr class="text-center">
                                    <!-- Customer Detail -->
                                    <td class="text-start">
                                        <strong>{{ $order->customer->first_name ?? '' }}
                                            {{ $order->customer->last_name ?? '' }}</strong><br>
                                        <small>Mobile:</small> {{ $order->customer->mobile_no ?? '-' }}
                                    </td>

                                    <td>{{ $order->order_no }}</td>

                                    <td>{{ $order->order_date }}</td>

                                    <td>₹{{ number_format($order->total_amount, 2) }}</td>

                                    <td>
                                        <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-primary">
                                            View
                                        </a>
                                    </td>

                                    <td>
                                        @if ($order->status === 'success')
                                            <span class="badge bg-success">Success</span>
                                        @elseif ($order->status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @else
                                            <div class="d-flex justify-content-center gap-2">
                                                <form action="{{ route('order.complete', $order->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        Complete
                                                    </button>
                                                </form>
                                                <form action="{{ route('order.reject', $order->id) }}" method="POST"
                                                    onsubmit="return confirm('Are you sure you want to reject this order?');">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
