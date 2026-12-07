
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | BookStore</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="app">
    <main class="auth">

        <div class="brand">
            <i class="fa-solid fa-book-open"></i>
            BookStore
        </div>

        <h1>Welcome Back</h1>
        <p class="subtitle">Log in to continue to your account</p>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <label class="field">
                <i class="fa-regular fa-envelope"></i>
                <input type="email" name="email"
                    placeholder="Email"
                    value="{{ old('email') }}" required>
            </label>

            <label class="field">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password"
                    placeholder="Password" required>
            </label>

            <div class="forgot">
                <a href="#">Forgot password?</a>
            </div>

            <button class="btn btn-primary" type="submit">
                Log In
            </button>
        </form>

        <p class="alt">
            Don't have an account?
            <a href="{{ url('/register') }}">Sign up</a>
        </p>

    </main>
</div>

<script src="https://kit.fontawesome.com/YOUR_KIT_CODE.js" crossorigin="anonymous"></script>

</body>
</html>
