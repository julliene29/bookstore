
@extends('layouts.customer')

@section('content')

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
