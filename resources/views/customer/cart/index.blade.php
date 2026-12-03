<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
</head>
<body>

    <h1>My Shopping Cart</h1>

    @if($items->count() > 0)

        <table border="1" cellpadding="10">
            <tr>
                <th>Book</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>

            @foreach($items as $item)
            <tr>
                <td>{{ $item->book->title }}</td>
                <td>{{ $item->book->price }} RWF</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->book->price * $item->quantity }} RWF</td>
            </tr>
            @endforeach

        </table>

        <br>

        <form action="{{ url('/checkout') }}" method="POST">
            @csrf
            <button type="submit">Checkout</button>
        </form>

    @else

        <p>Your cart is empty.</p>

    @endif

    <br>
    <a href="{{ route('books.index') }}">Continue Shopping</a>

</body>
</html>