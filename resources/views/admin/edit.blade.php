
@extends('layouts.admin')

@section('content')

<h2>Edit Book</h2>

{{-- Success Message --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Error Message --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- Validation Errors --}}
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
        <label>Book Title</label>
        <input type="text" name="title"
               value="{{ old('title', $book->title) }}" required>
    </div>

    <div>
        <label>Author</label>
        <input type="text" name="author"
               value="{{ old('author', $book->author) }}" required>
    </div>

    <div>
        <label>Description</label>
        <textarea name="description" required>{{ old('description', $book->description) }}</textarea>
    </div>

    <div>
        <label>Price (RWF)</label>
        <input type="number" name="price"
               value="{{ old('price', $book->price) }}" min="0" required>
    </div>

    <div>
        <label>Quantity</label>
        <input type="number" name="quantity"
               value="{{ old('quantity', $book->quantity) }}" min="0" required>
    </div>

    <button type="submit">Update Book</button>

    <a href="{{ route('admin.books.index') }}">Cancel</a>
</form>

@endsection
