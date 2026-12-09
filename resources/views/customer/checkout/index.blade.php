
@extends('layouts.customer')

@section('content')

<style>
.checkout-page {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 20px;
    color: #25213b;
    font-family: 'Poppins', sans-serif;
}

.checkout-heading h1 {
    font-size: 28px;
    margin-bottom: 6px;
}

.checkout-heading p {
    color: #77738a;
    margin-bottom: 30px;
}

.checkout-layout {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 25px;
    align-items: start;
}

.checkout-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(30, 20, 70, 0.06);
}

.checkout-card h2 {
    font-size: 19px;
    margin-bottom: 20px;
}

.checkout-item {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 0;
    border-bottom: 1px solid #eeeaf5;
}

.checkout-item:last-child {
    border-bottom: none;
}

.item-title {
    font-weight: 600;
    margin-bottom: 5px;
}

.item-details {
    color: #858195;
    font-size: 13px;
}

.item-price {
    color: #673ab7;
    font-weight: 600;
    white-space: nowrap;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin: 17px 0;
    color: #77738a;
}

.summary-row strong {
    color: #28233d;
}

.summary-total {
    border-top: 1px solid #eeeaf5;
    padding-top: 18px;
    font-size: 18px;
    font-weight: 700;
}

.wallet-box {
    background: #f5f1ff;
    border-radius: 10px;
    padding: 17px;
    margin: 20px 0;
}

.wallet-box p {
    color: #77738a;
    font-size: 13px;
    margin-bottom: 5px;
}

.wallet-box h3 {
    color: #673ab7;
    font-size: 22px;
}

.checkout-button {
    display: block;
    width: 100%;
    border: none;
    border-radius: 8px;
    background: #673ab7;
    color: white;
    padding: 14px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 20px;
}

.checkout-button:hover {
    background: #512da8;
}

.checkout-button:disabled {
    background: #aaa;
    cursor: not-allowed;
}

.back-link {
    display: inline-block;
    margin-top: 18px;
    color: #673ab7;
    text-decoration: none;
    font-size: 14px;
}

.balance-warning {
    color: #d93025;
    font-size: 13px;
    margin-top: 12px;
}

@media(max-width: 750px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }
}
</style>

<main class="checkout-page">

    <div class="checkout-heading">
        <h1>Checkout</h1>
        <p>Review your order and complete your purchase.</p>
    </div>

    @if(session('error'))
        <div style="background:#ffecec;color:#c62828;padding:12px;border-radius:8px;margin-bottom:20px;">
            {{ session('error') }}
        </div>
    @endif

    <div class="checkout-layout">

        <!-- Order Items -->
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

        <!-- Payment -->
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

                <a href="{{ route('wallet.index') }}" class="checkout-button" style="text-align:center;text-decoration:none;">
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
