
@extends('layouts.customer')

@section('content')

<style>
    .my-books-page {
        max-width: 1000px;
        margin: 35px auto;
        padding: 25px;
        min-height: 75vh;
    }

    .my-books-heading {
        margin-bottom: 25px;
    }

    .my-books-heading h1 {
        font-size: 27px;
        color: #211b3c;
        margin-bottom: 7px;
    }

    .my-books-heading p {
        color: #777;
        font-size: 14px;
    }

    .my-books-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .my-book-item {
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #e8e5f0;
        border-radius: 9px;
        padding: 15px;
        text-decoration: none;
        color: #211b3c;
        transition: 0.2s;
    }

    .my-book-item:hover {
        border-color: #6741d9;
        box-shadow: 0 3px 12px rgba(103, 65, 217, 0.08);
    }

    .my-book-icon {
        width: 55px;
        height: 55px;
        background: #f0edff;
        color: #6741d9;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-right: 15px;
        flex-shrink: 0;
    }

    .my-book-info {
        flex: 1;
    }

    .my-book-info h3 {
        font-size: 15px;
        margin-bottom: 5px;
        color: #211b3c;
    }

    .my-book-info p {
        color: #777;
        font-size: 13px;
    }

    .my-book-arrow {
        color: #777;
        font-size: 16px;
    }

    .empty-books {
        background: white;
        padding: 45px 20px;
        text-align: center;
        border: 1px solid #e8e5f0;
        border-radius: 9px;
        color: #777;
    }

    .empty-books i {
        font-size: 35px;
        color: #6741d9;
        margin-bottom: 12px;
    }

    @media(max-width: 600px) {
        .my-books-page {
            margin: 20px auto;
            padding: 15px;
        }
    }
</style>

<div class="my-books-page">

    <div class="my-books-heading">
        <h1>My Books</h1>
        <p>Books you have purchased.</p>
    </div>

    <div class="my-books-list">

        @forelse($books as $book)

            <div class="my-book-item">

                <div class="my-book-icon">
                    <i class="fa-solid fa-book"></i>
                </div>

                <div class="my-book-info">
                    <h3>{{ $book->title }}</h3>
                    <p>by {{ $book->author }}</p>
                </div>

                <div class="my-book-arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </div>

            </div>

        @empty

            <div class="empty-books">
                <i class="fa-solid fa-book-open"></i>
                <h3>No Books Purchased Yet</h3>
                <p>Your purchased books will appear here.</p>
            </div>

        @endforelse

    </div>

</div>

@endsection
