@extends('layouts.admin')

@section('content')

<div class="dashboard-heading">
    <h1>Dashboard</h1>
    <p>Welcome to your BookStore administration panel.</p>
</div>

{{-- DASHBOARD STATISTICS --}}
<div class="dashboard-cards">

    <div class="dashboard-card">
        <i class="fa-solid fa-book-open" style="font-size: 25px; color: #673ab7; margin-bottom: 15px;"></i>
        <h3>Total Books</h3>
        <h2>{{ $books }}</h2>
        <p>Books available in your store</p>
    </div>

    <div class="dashboard-card">
        <i class="fa-solid fa-users" style="font-size: 25px; color: #673ab7; margin-bottom: 15px;"></i>
        <h3>Total Users</h3>
        <h2>{{ $users }}</h2>
        <p>Registered customers</p>
    </div>

    <div class="dashboard-card">
        <i class="fa-solid fa-cart-shopping" style="font-size: 25px; color: #673ab7; margin-bottom: 15px;"></i>
        <h3>Total Orders</h3>
        <h2>{{ $orders }}</h2>
        <p>Orders placed by customers</p>
    </div>

    <div class="dashboard-card">
        <i class="fa-solid fa-coins" style="font-size: 25px; color: #673ab7; margin-bottom: 15px;"></i>
        <h3>Total Earnings</h3>
        <h2>{{ number_format($earnings) }} RWF</h2>
        <p>Total completed sales</p>
    </div>

</div>

{{-- RECENT ORDERS --}}
<div class="recent-orders">

    <h2>Recent Orders</h2>

    <div class="table-container">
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
                        <td>{{ optional($order->user)->name ?? 'Unknown User' }}</td>
                        <td>{{ $order->items->sum('quantity') }}</td>
                        <td>{{ number_format($order->total_amount) }} RWF</td>
                        <td>{{ $order->created_at->format('d M, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">
                            No orders yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="text-align: right; margin-top: 18px;">
        <a href="{{ route('admin.orders.index') }}"
           style="color: #673ab7; font-size: 13px; font-weight: 600;">
            View All Orders →
        </a>
    </div>

</div>

@endsection