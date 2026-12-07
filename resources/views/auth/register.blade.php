
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | BookStore</title>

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

        <h1>Create Account</h1>
        <p class="subtitle">Create your account and start reading</p>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf

            <label class="field">
                <i class="fa-regular fa-user"></i>
                <input type="text" name="name"
                    placeholder="Full Name"
                    value="{{ old('name') }}" required>
            </label>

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

            <label class="field">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password_confirmation"
                    placeholder="Confirm Password" required>
            </label>

            <button class="btn btn-primary" type="submit">
                Sign Up
            </button>
        </form>

        <p class="alt">
            Already have an account?
            <a href="{{ url('/login') }}">Log in</a>
        </p>

    </main>
</div>

</body>
</html>
