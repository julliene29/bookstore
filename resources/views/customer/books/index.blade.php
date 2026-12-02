<!DOCTYPE html>
<html>
<head>
    <title>Available Books</title>
</head>
<body>

    <h1>Available Books</h1>

    @foreach($books as $book)

        <div>
            <h3>{{ $book->title }}</h3>

            <p>Author: {{ $book->author }}</p>

            <p>Description: {{ $book->description }}</p>

            <p>Price: {{ $book->price }} RWF</p>

            <p>Available: {{ $book->quantity }}</p>

            <form action="{{ route('cart.store') }}" method="POST">
                @csrf

                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <input type="number" name="quantity" value="1" min="1" max="{{ $book->quantity }}">

                <button type="submit">Add to Cart</button>
            </form>
        </div>

        <hr>

    @endforeach

</body>
</html>