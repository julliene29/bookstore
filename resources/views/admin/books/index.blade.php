<html>
    <head>
        <title>Book Details</title>
    </head>
    <body>
        <table border="1" collspacing="0" cellpadding="5">
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Description</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Created At</th>
        </tr>
        @foreach ($books as $book)
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->description }}</td>
            <td>${{ $book->price }}</td>
            <td>{{ $book->quantity }}</td>
            <td>{{ $book->created_at }}</td>
        </tr> 
        @endforeach 
        </table> 
    </body>
</html>