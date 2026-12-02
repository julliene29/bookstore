<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
</head>
<body>
    <h1>{{ $book->title }}</h1>
    <p><strong>Author:</strong> {{ $book->author }}</p>
    <p><strong>Description:</strong> {{ $book->description }}</p>
    <p><strong>Price:</strong> ${{ $book->price }}</p>
    <p><strong>Quantity:</strong> {{ $book->quantity }}</p>
    <p><strong>Created At:</strong> {{ $book->created_at }}</p>
</body>
</html>