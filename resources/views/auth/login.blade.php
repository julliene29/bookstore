<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="login-container">
        <div class="login-form">
            <h2>Welcome Back</h2>
            <p>Login to your BookStore account</p>

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                        @if ($errors->any())
                            <p style="color: red;">
                                {{ $errors->first() }}
                            </p>
                        @endif
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email">
                <br><br>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password">
                <br><br>

                <button type="submit">Login</button>
            </form>

            <p>Don't have an account?
                <a href="{{ url('/register') }}">Register</a>
            </p>
        </div>
    </div>

</body>
</html>