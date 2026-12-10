
@extends('layouts.admin')

@section('content')

<div class="books-page">

    <div class="page-header">
        <h2>Add New Book</h2>
        <a href="{{ route('admin.books.index') }}" class="primary-btn">Back to Books</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.books.store') }}" method="POST">
        @csrf

        <div>
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div>
            <label>Author</label>
            <input type="text" name="author" value="{{ old('author') }}" required>
        </div>

        <div>
            <label>Description</label>
            <textarea name="description" required>{{ old('description') }}</textarea>
        </div>

        <div>
            <label>Price (RWF)</label>
            <input type="number" name="price" value="{{ old('price') }}" min="0" step="0.01" required>
        </div>

        <div>
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ old('quantity') }}" min="0" required>
        </div>

        <button type="submit">Save Book</button>
        <a href="{{ route('books.index') }}">Cancel</a>
    </form>

</div>

@endsection
