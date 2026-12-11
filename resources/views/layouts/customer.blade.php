
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookStore</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <header class="customer-header">

        <a href="{{ url('/books') }}" class="customer-logo">
            <i class="fa-solid fa-book-open"></i>
            BookStore
        </a>

        <nav>
            <a href="{{ route('customer.dashboard') }}">
            <i class="fa-solid fa-house"></i> Home
        </a>

            <a href="{{ route('books.index') }}"
            class="{{ request()->routeIs('books.index') ? 'active' : '' }}">
                <i class="fa-solid fa-book"></i>
                Books
            </a>
        

            <a href="{{ url('/cart') }}">
                <i class="fa-solid fa-cart-shopping"></i> Cart
            </a>

            <a href="{{ url('/my-orders') }}">
                My Orders
            </a>

            <a href="{{ route('my-books.index') }}">
                <i class="fa-solid fa-book"></i> My Books
            </a>

            <a href="{{ url('/wallet') }}">
                <i class="fa-solid fa-wallet"></i> Wallet
            </a>
        </nav>

        <div class="customer-user">
            @auth
                <span>
                    <i class="fa-solid fa-user"></i>
                    {{ Auth::user()->name }}
                </span>

                <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn">
                        Logout
                    </button>
                </form>
            @endauth
        </div>

    </header>

    @yield('content')

</body>
</html>
