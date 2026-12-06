
@extends('layouts.admin')

@section('content')

<h2>Add New Book</h2>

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

<form action="{{ route('admin.books.store') }}" method="POST">
    @csrf

    <div>
        <label>Book Title</label>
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
        <input type="number" name="price" value="{{ old('price') }}" min="0" required>
    </div>

    <div>
        <label>Quantity</label>
        <input type="number" name="quantity" value="{{ old('quantity') }}" min="0" required>
    </div>

    <button type="submit">Save Book</button>

    <a href="{{ route('admin.books.index') }}">Cancel</a>
</form>

@endsection
