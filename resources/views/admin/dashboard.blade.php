
@extends('layouts.admin')

@section('content')

<h2>Dashboard</h2>

<div class="dashboard-cards">

    <div class="card">
        <i class="fa-solid fa-book-open"></i>
        <h3>{{ $books }}</h3>
        <p>Total Books</p>
    </div>

    <div class="card">
        <i class="fa-solid fa-users"></i>
        <h3>{{ $users }}</h3>
        <p>Total Users</p>
    </div>

    <div class="card">
        <i class="fa-solid fa-cart-shopping"></i>
        <h3>{{ $orders }}</h3>
        <p>Total Orders</p>
    </div>

    <div class="card">
        <i class="fa-solid fa-coins"></i>
        <h3>{{ number_format($earnings) }} RWF</h3>
        <p>Total Earnings</p>
    </div>

</div>

<h3>Recent Orders</h3>

<table>
    <thead>
        <tr>
            <th>Order</th>
            <th>User</th>
            <th>Books</th>
            <th>Amount</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        @forelse($recentOrders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>{{ $order->user->name }}</td>
                <td>{{ $order->items->sum('quantity') }}</td>
                <td>{{ number_format($order->total_amount) }} RWF</td>
                <td>{{ $order->created_at->format('d M, Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No orders yet.</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection
