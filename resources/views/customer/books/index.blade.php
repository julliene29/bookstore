
@extends('layouts.customer')

@section('content')

<div class="customer-books-page">

    <div class="customer-books-heading">
        <div>
            <span>OUR COLLECTION</span>
            <h1>Explore Our Books</h1>
            <p>Find your favourite books and add them to your cart.</p>
        </div>

        <a href="{{ route('cart.index') }}" class="books-checkout-btn">
            <i class="fa-solid fa-cart-shopping"></i>
            Checkout
        </a>
    </div>

    @if(session('success'))
        <div class="customer-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="customer-error">
            {{ session('error') }}
        </div>
    @endif

    <div class="customer-books-grid">

        @forelse($books as $book)

            <div class="customer-book-card">

                <div class="customer-book-cover">
                    <i class="fa-solid fa-book-open"></i>
                </div>

                <div class="customer-book-info">

                    <h3>{{ $book->title }}</h3>

                    <p class="customer-book-author">
                        By {{ $book->author }}
                    </p>

                    <p class="customer-book-description">
                        {{ $book->description }}
                    </p>

                    <div class="customer-book-bottom">

                        <div>
                            <strong>
                                {{ number_format($book->price) }} RWF
                            </strong>
                            <small>
                                {{ $book->quantity }} available
                            </small>
                        </div>

                    </div>

                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <input type="hidden" name="quantity" value="1">

                        <button type="submit" class="customer-add-cart-btn">
                            <i class="fa-solid fa-cart-plus"></i>
                            Add to Cart
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="customer-no-books">
                <i class="fa-solid fa-book"></i>
                <h3>No Books Available</h3>
                <p>There are currently no books available in the store.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
