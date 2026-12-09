
@extends('layouts.customer')

@section('content')

<main class="checkout-page">

    <div class="checkout-heading">
        <h1>Checkout</h1>
        <p>Review your order and complete your purchase.</p>
    </div>

    @if(session('error'))
        <div class="checkout-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="checkout-layout">

        <section class="checkout-card">
            <h2>Order Summary</h2>

            @foreach($items as $item)
                <div class="checkout-item">
                    <div>
                        <div class="item-title">{{ $item->title }}</div>
                        <div class="item-details">
                            By {{ $item->author }}<br>
                            Quantity: {{ $item->quantity }}
                        </div>
                    </div>

                    <div class="item-price">
                        {{ number_format($item->price * $item->quantity) }} RWF
                    </div>
                </div>
            @endforeach

            <div class="summary-row summary-total">
                <span>Total Amount</span>
                <strong>{{ number_format($total) }} RWF</strong>
            </div>
        </section>

        <section class="checkout-card">
            <h2>Payment Details</h2>

            <div class="wallet-box">
                <p>Available Wallet Balance</p>
                <h3>
                    {{ number_format($wallet->balance ?? 0) }} RWF
                </h3>
            </div>

            <div class="summary-row">
                <span>Order Total</span>
                <strong>{{ number_format($total) }} RWF</strong>
            </div>

            <div class="summary-row">
                <span>Remaining Balance</span>
                <strong>
                    {{ number_format(($wallet->balance ?? 0) - $total) }} RWF
                </strong>
            </div>

            @if(!$wallet || $wallet->balance < $total)

                <p class="balance-warning">
                    Insufficient wallet balance. Please deposit money before checkout.
                </p>

                <a href="{{ route('wallet.index') }}" class="checkout-button checkout-link">
                    Add Money to Wallet
                </a>

            @else

                <form action="{{ route('checkout') }}" method="POST">
                    @csrf

                    <button type="submit" class="checkout-button">
                        <i class="fa-solid fa-lock"></i>
                        Confirm & Place Order
                    </button>
                </form>

            @endif

            <a href="{{ route('cart.index') }}" class="back-link">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Cart
            </a>
        </section>

    </div>

</main>

@endsection
