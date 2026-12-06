
@extends('layouts.admin')

@section('content')

<div class="books-page">

    <div class="page-header">
        <h2>Books Management</h2>

        <a href="{{ route('admin.books.create') }}" class="primary-btn">
            + Add New Book
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="books-search">
        <input type="text" placeholder="Search books...">
    </div>

    <div class="books-table-wrap">
        <table class="books-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Price (RWF)</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ number_format($book->price) }}</td>
                        <td>{{ $book->quantity }}</td>
                        <td>
                            <a href="{{ route('admin.books.edit', $book->id) }}"
                               class="edit-btn">Edit</a>

                            <form action="{{ route('admin.books.destroy', $book->id) }}"
                                  method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this book?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No books available.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
