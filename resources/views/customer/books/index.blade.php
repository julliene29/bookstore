
@extends('layouts.customer')

@section('content')

<main class="books-main">

    <div class="books-heading">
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

    <div class="books-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input
            type="text"
            id="bookSearch"
            placeholder="Search by book title or author..."
        >
    </div>

    <div class="books-grid" id="booksGrid">

        @forelse($books as $book)

            <div class="book-card"
                 data-title="{{ strtolower($book->title) }}"
                 data-author="{{ strtolower($book->author) }}">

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
                        <strong>{{ number_format($book->price) }} RWF</strong>
                        <small>{{ $book->quantity }} available</small>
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

    <p id="noSearchResults" class="no-books" hidden>
        No books match your search.
    </p>

</main>

<script>
    const searchInput = document.getElementById('bookSearch');
    const bookCards = document.querySelectorAll('.book-card');
    const noResults = document.getElementById('noSearchResults');

    searchInput.addEventListener('input', function () {
        const value = this.value.toLowerCase().trim();
        let visible = 0;

        bookCards.forEach(function (card) {
            const title = card.dataset.title;
            const author = card.dataset.author;

            if (title.includes(value) || author.includes(value)) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        noResults.hidden = visible !== 0;
    });
</script>

@endsection
