
@extends('layouts.customer')

@section('content')

<style>
    .cart-container {
        max-width: 1050px;
        margin: 35px auto;
        padding: 0 20px;
    }

    .cart-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 25px;
    }

    .cart-heading a {
        color: #252044;
        font-size: 20px;
    }

    .cart-heading h2 {
        font-size: 24px;
        color: #17172f;
    }

    .cart-card {
        background: #fff;
        border: 1px solid #e8e6ef;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 18px 0;
        border-bottom: 1px solid #eee;
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-book h3 {
        font-size: 15px;
        color: #22203c;
        margin-bottom: 5px;
    }

    .cart-book p {
        font-size: 12px;
        color: #777;
    }

    .cart-price {
        font-weight: 600;
        font-size: 14px;
        white-space: nowrap;
    }

    .cart-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid #e5e3eb;
        padding: 5px 9px;
        border-radius: 7px;
    }

    .quantity-control button {
        border: none;
        background: none;
        cursor: pointer;
        font-size: 17px;
        color: #292044;
    }

    .delete-btn {
        border: none;
        background: none;
        color: #999;
        cursor: pointer;
        font-size: 16px;
    }

    .cart-summary {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        color: #555;
    }

    .cart-total {
        border-top: 1px solid #eee;
        padding-top: 18px;
        font-weight: 700;
        color: #17172f;
        font-size: 17px;
    }

    .checkout-btn {
        display: block;
        width: 100%;
        padding: 14px;
        margin-top: 18px;
        background: #6335c5;
        color: white;
        text-align: center;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .checkout-btn:hover {
        background: #4f28a8;
    }

    .continue-shopping {
        display: inline-block;
        margin-top: 15px;
        color: #6335c5;
        font-size: 13px;
    }

    .empty-cart {
        text-align: center;
        padding: 45px 20px;
    }

    .empty-cart i {
        font-size: 40px;
        color: #6335c5;
        margin-bottom: 15px;
    }

    .alert {
        padding: 12px 15px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 13px;
    }

    .alert-success {
        background: #e9f8ef;
        color: #247443;
    }

    .alert-error {
        background: #fdecec;
        color: #b42318;
    }

    @media(max-width: 600px) {
        .cart-item {
            flex-wrap: wrap;
        }

        .cart-actions {
            width: 100%;
            justify-content: space-between;
        }

        .cart-heading h2 {
            font-size: 20px;
        }
    }
</style>

<div class="cart-container">

    <div class="cart-heading">
        <a href="{{ route('books.index') }}">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h2>Your Cart</h2>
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

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if($items->count() > 0)

        @php
            $total = 0;
        @endphp

        <div class="cart-card">

            @foreach($items as $item)

                @php
                    $subtotal = $item->book->price * $item->quantity;
                    $total += $subtotal;
                @endphp

                <div class="cart-item">

                    <div class="cart-book">
                        <h3>{{ $item->book->title }}</h3>
                        <p>By {{ $item->book->author }}</p>
                    </div>

                    <div class="cart-actions">

                        <form action="{{ route('cart.update', $item->id) }}"
                              method="POST">
                            @csrf

                            <input type="hidden"
                                   name="quantity"
                                   value="{{ $item->quantity - 1 }}">

                            <div class="quantity-control">
                                <button type="submit"
                                    {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                    −
                                </button>

                                <span>{{ $item->quantity }}</span>

                                <button type="button"
                                    onclick="this.closest('.cart-actions').querySelector('.plus-form').submit()">
                                    +
                                </button>
                            </div>
                        </form>

                        <form class="plus-form"
                              action="{{ route('cart.update', $item->id) }}"
                              method="POST"
                              style="display:none;">
                            @csrf
                            <input type="hidden"
                                   name="quantity"
                                   value="{{ $item->quantity + 1 }}">
                        </form>

                        <div class="cart-price">
                            {{ number_format($subtotal) }} RWF
                        </div>

                        <form action="{{ route('cart.destroy', $item->id) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="delete-btn"
                                onclick="return confirm('Remove this book from cart?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="cart-card">

            <div class="cart-summary">
                <span>Subtotal</span>
                <strong>{{ number_format($total) }} RWF</strong>
            </div>

            <div class="cart-summary cart-total">
                <span>Total</span>
                <strong>{{ number_format($total) }} RWF</strong>
            </div>

            <form action="{{ url('/checkout') }}" method="POST">
                @csrf

                   <a href="{{ route('checkout.show') }}" class="checkout-btn">
                   Proceed to Checkout
                 </a>
            </form>

        </div>

    @else

        <div class="cart-card empty-cart">
            <i class="fa-solid fa-cart-shopping"></i>

            <h3>Your Cart is Empty</h3>

            <p>You haven't added any books to your cart yet.</p>

            <a href="{{ route('books.index') }}" class="checkout-btn">
                Browse Books
            </a>
        </div>

    @endif

    <a href="{{ route('books.index') }}" class="continue-shopping">
        Continue Shopping
    </a>

</div>

@endsection
