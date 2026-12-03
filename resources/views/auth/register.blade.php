<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="register-container">
        <div class="register-form">
            <h2>Create Account</h2>
            <p>Join BookStore today</p>

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name">
                <br><br>

                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email">
                <br><br>

                <label>Password</label>
                <input type="password" name="password" placeholder="Create password">
                <br><br>
                
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm password">
                <br><br>

                <button type="submit">Create Account</button>
            </form>

            <p>Already have an account?
                <a href="{{ url('/login') }}">Login</a>
            </p>
        </div>
    </div>

</body>
</html>