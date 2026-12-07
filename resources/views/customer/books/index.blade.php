
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Books | BookStore</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="customer-page">

    <header class="customer-header">
        <a href="{{ url('/books') }}" class="customer-logo">
            <i class="fa-solid fa-book-open"></i>
            BookStore
        </a>

        <nav>
            <a href="{{ url('/books') }}" class="customer-active">Books</a>
            <a href="{{ url('/cart') }}">Cart</a>
            <a href="{{ url('/my-orders') }}">My Books</a>
            <a href="{{ url('/wallet') }}">Wallet</a>
        </nav>
    </header>

    <main class="customer-main">

        <div class="customer-heading">
            <div>
                <h1>Discover Books</h1>
                <p>Find your next favorite book.</p>
            </div>

            <a href="{{ url('/cart') }}" class="cart-link">
                <i class="fa-solid fa-cart-shopping"></i>
                My Cart
            </a>
        </div>

        @if(session('success'))
            <div class="customer-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="customer-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="customer-error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="books-grid">

            @forelse($books as $book)

                <div class="book-card">

                    <div class="book-cover">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div class="book-info">
                        <h3>{{ $book->title }}</h3>

                        <p class="book-author">
                            By {{ $book->author }}
                        </p>

                        <p class="book-description">
                            {{ $book->description }}
                        </p>

                        <div class="book-bottom">
                            <div>
                                <strong>{{ number_format($book->price) }} RWF</strong>
                                <small>
                                    {{ $book->quantity }} available
                                </small>
                            </div>
                        </div>

                        @if($book->quantity > 0)
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf

                                <input type="hidden" name="book_id" value="{{ $book->id }}">

                                <input
                                    type="number"
                                    name="quantity"
                                    value="1"
                                    min="1"
                                    max="{{ $book->quantity }}"
                                    class="book-quantity"
                                    required
                                >

                                <button type="submit" class="add-cart-btn">
                                    <i class="fa-solid fa-cart-plus"></i>
                                    Add to Cart
                                </button>
                            </form>
                        @else
                            <button class="add-cart-btn" disabled>
                                Out of Stock
                            </button>
                        @endif

                    </div>
                </div>

            @empty
                <p class="no-books">No books available at the moment.</p>
            @endforelse

        </div>

    </main>
</div>

</body>
</html>
