
@extends('layouts.customer')

@section('content')

<div class="customer-main">

    <div class="customer-heading">
        <h2>My Orders</h2>
        <p>View your purchase history and order details.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @forelse($orders as $order)

        <div class="book-card" style="padding: 25px; margin-bottom: 20px;">

            <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:15px;">
                <div>
                    <h3>Order #{{ $order->order_number }}</h3>
                    <p>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}</p>
                </div>

                <div>
                    <strong>{{ ucfirst($order->status) }}</strong>
                    <h3>{{ number_format($order->total_amount) }} RWF</h3>
                </div>
            </div>

            <hr style="margin:20px 0;">

            <h4>Books Purchased</h4>

            @foreach($order->items as $item)
                <div style="display:flex; justify-content:space-between; gap:15px; padding:12px 0;">
                    <div>
                        <strong>{{ $item->title }}</strong>
                        <p>By {{ $item->author }}</p>
                        <small>Quantity: {{ $item->quantity }}</small>
                    </div>

                    <strong>{{ number_format($item->subtotal) }} RWF</strong>
                </div>
            @endforeach

        </div>

    @empty

        <div class="book-card" style="padding:30px; text-align:center;">
            <i class="fa-solid fa-receipt" style="font-size:40px;"></i>
            <h3>No Orders Yet</h3>
            <p>You have not purchased any books yet.</p>
            <a href="{{ url('/books') }}" class="btn">Browse Books</a>
        </div>

    @endforelse

</div>

@endsection
