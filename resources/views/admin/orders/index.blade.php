{{-- resources/views/admin/orders/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4 fw-bold text-primary">📦 Orders Management</h1>

        <div class="card shadow-lg border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Total</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created At</th>
                                <th scope="col" class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->user->name ?? 'Guest' }}</td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td>
                                        <span class="badge
                                            @if($order->status == 'approved') bg-success
                                            @elseif($order->status == 'rejected') bg-danger
                                            @else bg-warning text-dark @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                            👁 View
                                        </a>
                                        <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-sm btn-primary">
                                            ✏️ Edit
                                        </a>
                                        <form action="{{ route('orders.approve', $order->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('PUT') <!-- هنا تحول POST إلى PUT -->
                                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                        </form>

                                        <form action="{{ route('orders.reject', $order->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($orders->isEmpty())
                    <div class="alert alert-warning text-center mt-3">
                        🚫 No orders found.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection