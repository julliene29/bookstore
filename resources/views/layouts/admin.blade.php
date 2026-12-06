
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookStore Admin</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="sidebar">
        <div class="logo">
            <i class="fa-solid fa-book-open"></i>
            <span>BookStore</span>
        </div>

        <a href="{{ url('/admin') }}">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <a href="{{ url('/admin/books') }}">
            <i class="fa-solid fa-book"></i> Books
        </a>

        <a href="{{ url('/admin/orders') }}">
            <i class="fa-solid fa-cart-shopping"></i> Orders
        </a>

        <a href="{{ url('/admin/users') }}">
            <i class="fa-solid fa-users"></i> Users
        </a>

        <a href="{{ url('/admin/settings') }}">
            <i class="fa-solid fa-gear"></i> Settings
        </a>
    </div>

    <div class="main">
        @yield('content')
    </div>

</body>
</html>
