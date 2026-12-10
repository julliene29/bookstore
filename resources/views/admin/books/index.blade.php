
@extends('layouts.admin')

@section('content')

<div class="admin-container">

    <div class="page-heading">
        <div>
            <h1>Books Management</h1>
            <p>Manage all books available in your bookstore.</p>
        </div>

        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Add New Book
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    <div class="content-card">

        <h2>All Books ({{ $books->count() }})</h2>

        <div class="table-container">
            <table>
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
                                <div class="table-actions">
                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                       class="btn btn-primary">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.books.destroy', $book->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this book?')">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                No books available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
