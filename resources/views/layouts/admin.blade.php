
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

<div class="admin-layout">

    <div class="sidebar">
        <div class="sidebar-logo">
            <i class="fa-solid fa-book-open"></i>
            <span>BookStore</span>
        </div>

        <nav class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            <a href="{{ route('admin.books.index') }}">
                <i class="fa-solid fa-book"></i> Books
            </a>

            <a href="{{ route('admin.orders.index') }}">
                <i class="fa-solid fa-cart-shopping"></i> Orders
            </a>

            <a href="{{ route('admin.users.index') }}">
                <i class="fa-solid fa-users"></i> Users
            </a>

            <a href="{{ route('admin.settings.index') }}">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </nav>
    </div>

<div class="admin-main">

    <div class="admin-header">
        <h2></h2>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-right-from-bracket"></i>
                Logout
            </button>
        </form>
    </div>

    @yield('content')
</div>


</div>

</body>
</html>
