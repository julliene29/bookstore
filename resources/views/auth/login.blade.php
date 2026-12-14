
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | BookStore</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="auth-screen">

    <div class="auth-card">

        <a href="{{ route('home') }}" class="auth-brand">
            <i class="fa-solid fa-book-open"></i>
            <span>BookStore</span>
        </a>

        <h1>Welcome Back</h1>

        {{-- Login Error --}}
        @if (session('error'))
            <div class="auth-error">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="auth-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.submit') }}" method="POST">
            @csrf

            <div class="auth-field">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" name="email"
                       placeholder="Email"
                       value="{{ old('email') }}" required>
            </div>

            <div class="auth-field">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password"
                       placeholder="Password" required>
            </div>

            <div class="auth-forgot">
                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" class="auth-button">Log In</button>
        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="{{ route('register') }}">Sign up</a>
        </p>

    </div>

</body>
</html>
