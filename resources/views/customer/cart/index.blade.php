
@extends('layouts.customer')

@section('content')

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

        @php $total = 0; @endphp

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
                        <p>Price: {{ number_format($item->book->price) }} RWF</p>
                    </div>

                    <div class="cart-actions">

                        <form action="{{ route('cart.update', $item->id) }}"
                              method="POST">
                            @csrf

                            <input type="hidden" name="quantity"
                                   value="{{ max(1, $item->quantity - 1) }}">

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
                            <input type="hidden" name="quantity"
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
                                onclick="return confirm('Are you sure you want to remove this book?')">
                                <i class="fa-solid fa-trash"></i>
                                Remove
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

            <a href="{{ route('checkout.show') }}" class="checkout-btn">
                Proceed to Checkout
            </a>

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
