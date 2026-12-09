
@extends('layouts.customer')

@section('content')

<style>
    .books-main {
        max-width: 1200px;
        margin: 35px auto;
        padding: 0 25px;
    }

    .books-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .books-heading h1 {
        color: #292044;
        font-size: 28px;
        margin-bottom: 6px;
    }

    .books-heading p {
        color: #777;
        font-size: 14px;
    }

    .books-search {
        position: relative;
        margin-bottom: 28px;
    }

    .books-search i {
        position: absolute;
        left: 16px;
        top: 15px;
        color: #888;
    }

    .books-search input {
        width: 100%;
        padding: 14px 15px 14px 45px;
        border: 1px solid #e4e0ed;
        border-radius: 8px;
        outline: none;
        font-size: 14px;
    }

    .books-search input:focus {
        border-color: #6741d9;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .book-card {
        background: white;
        border: 1px solid #eeeaf5;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .book-cover {
        height: 155px;
        background: #f0edff;
        color: #6741d9;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        margin-bottom: 17px;
    }

    .book-info {
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .book-info h3 {
        color: #292044;
        font-size: 17px;
        margin-bottom: 6px;
    }

    .book-author {
        color: #777;
        font-size: 13px;
        margin-bottom: 10px;
    }

    .book-description {
        color: #777;
        font-size: 13px;
        line-height: 1.6;
        min-height: 42px;
        margin-bottom: 15px;
    }

    .book-bottom {
        margin-top: auto;
        margin-bottom: 15px;
    }

    .book-bottom strong {
        display: block;
        color: #6741d9;
        font-size: 18px;
        margin-bottom: 5px;
    }

    .book-bottom small {
        color: #777;
        font-size: 12px;
    }

    .book-card form {
        display: flex;
        gap: 10px;
        margin-top: 5px;
    }

    .book-quantity {
        width: 65px;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 7px;
    }

    .add-cart-btn {
        flex: 1;
        background: #6741d9;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 11px;
        cursor: pointer;
        font-weight: 600;
    }

    .add-cart-btn:hover {
        background: #512da8;
    }

    .add-cart-btn:disabled {
        background: #aaa;
        cursor: not-allowed;
    }

    .customer-success,
    .customer-error {
        padding: 13px 16px;
        border-radius: 7px;
        margin-bottom: 18px;
    }

    .customer-success {
        background: #e8f8ee;
        color: #217346;
    }

    .customer-error {
        background: #fdeaea;
        color: #b42318;
    }

    .no-books {
        color: #777;
        padding: 25px;
        text-align: center;
        grid-column: 1 / -1;
    }

    @media(max-width: 850px) {
        .books-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 550px) {
        .books-grid {
            grid-template-columns: 1fr;
        }

        .books-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 15px;
        }

        .books-main {
            padding: 0 15px;
        }
    }
</style>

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
