
@extends('layouts.admin')

@section('content')

<div class="books-page">

    <div class="page-header">
        <h2>Edit Book</h2>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Back to Books</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $book->title) }}" required>
        </div>

        <div>
            <label>Author</label>
            <input type="text" name="author" value="{{ old('author', $book->author) }}" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" required>{{ old('description', $book->description) }}</textarea>
        </div>

        <div>
            <label>Price (RWF)</label>
            <input type="number" name="price" value="{{ old('price', $book->price) }}" min="0" step="0.01" required>
        </div>

        <div>
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ old('quantity', $book->quantity) }}" min="0" required>
        </div>

        <button type="submit">Update Book</button>
        <a href="{{ route('books.index') }}">Cancel</a>
    </form>

</div>

@endsection
