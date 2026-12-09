
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookStore | Discover Your Next Book</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="welcome-page">

    <!-- NAVIGATION -->
    <header class="welcome-header">
        <a href="/" class="welcome-logo">
            <i class="fa-solid fa-book-open"></i> BookStore
        </a>

        <nav class="welcome-nav">
            <a href="#home">Home</a>
            <a href="#categories">Categories</a>
            <a href="#featured">Books</a>
            <a href="#about">About Us</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="welcome-nav-button">Get Started</a>
        </nav>
    </header>

    <!-- HERO -->
    <section class="welcome-hero" id="home">

        <div class="welcome-content">
            <span class="welcome-tag">
                <i class="fa-solid fa-star"></i> YOUR WORLD OF BOOKS
            </span>

            <h1>
                Open a Book,
                <span>Open Your Mind.</span>
            </h1>

            <p>
                Discover amazing books, gain new knowledge and explore
                endless possibilities. Your next favorite book is waiting for you.
            </p>

            <div class="welcome-buttons">
                <a href="{{ route('register') }}" class="welcome-login">
                    Explore BookStore <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="#featured" class="welcome-register">
                    Discover Books
                </a>
            </div>

            <div class="welcome-trust">
                <div><i class="fa-solid fa-check-circle"></i> Easy Shopping</div>
                <div><i class="fa-solid fa-check-circle"></i> Secure Wallet</div>
                <div><i class="fa-solid fa-check-circle"></i> Your Books Anytime</div>
            </div>
        </div>

        <div class="welcome-image">
            <div class="hero-book-decoration">
                <i class="fa-solid fa-book-open"></i>
                <span>READ MORE.</span>
                <strong>KNOW MORE.</strong>
                <small>Discover something new every day.</small>
            </div>

            <div class="hero-small-card">
                <i class="fa-solid fa-book"></i>
                <div>
                    <strong>Find Your Next Read</strong>
                    <small>Start your reading journey</small>
                </div>
            </div>
        </div>

    </section>

    <!-- BENEFITS -->
    <section class="welcome-benefits">
        <div>
            <i class="fa-solid fa-book"></i>
            <h3>Explore Books</h3>
            <p>Discover books across different subjects.</p>
        </div>

        <div>
            <i class="fa-solid fa-cart-shopping"></i>
            <h3>Easy Shopping</h3>
            <p>Select your books and checkout easily.</p>
        </div>

        <div>
            <i class="fa-solid fa-wallet"></i>
            <h3>Digital Wallet</h3>
            <p>Manage your shopping balance conveniently.</p>
        </div>

        <div>
            <i class="fa-solid fa-book-open-reader"></i>
            <h3>My Books</h3>
            <p>Keep track of the books you purchase.</p>
        </div>
    </section>

    <!-- CATEGORIES -->
    <section class="welcome-section" id="categories">
        <div class="section-heading">
            <span>EXPLORE YOUR INTERESTS</span>
            <h2>Find Books You Love</h2>
            <p>There is always something new to discover.</p>
        </div>

        <div class="category-grid">
            <div class="category-card">
                <i class="fa-solid fa-graduation-cap"></i>
                <h3>Education</h3>
                <p>Learn and grow every day.</p>
            </div>

            <div class="category-card">
                <i class="fa-solid fa-laptop-code"></i>
                <h3>Technology</h3>
                <p>Discover the world of innovation.</p>
            </div>

            <div class="category-card">
                <i class="fa-solid fa-lightbulb"></i>
                <h3>Business</h3>
                <p>Build your ideas and knowledge.</p>
            </div>

            <div class="category-card">
                <i class="fa-solid fa-book-open"></i>
                <h3>Fiction</h3>
                <p>Explore stories and imagination.</p>
            </div>
        </div>
    </section>

    <!-- FEATURED BOOKS -->
    <section class="welcome-section featured-section" id="featured">
        <div class="section-heading">
            <span>OUR COLLECTION</span>
            <h2>Discover Our Books</h2>
            <p>Take a look at some of the books available in our bookstore.</p>
        </div>

        <div class="featured-grid">
            @forelse($books as $book)
                <div class="featured-book">
                    <div class="featured-book-cover">
                        <i class="fa-solid fa-book-open"></i>
                    </div>

                    <div class="featured-book-info">
                        <h3>{{ $book->title }}</h3>
                        <p>by {{ $book->author }}</p>

                        <div class="featured-book-bottom">
                            <strong>{{ number_format($book->price) }} RWF</strong>
                            <span>{{ $book->quantity > 0 ? 'Available' : 'Out of stock' }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="featured-empty">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>Books Coming Soon</h3>
                    <p>Our book collection will appear here.</p>
                </div>
            @endforelse
        </div>

        <div class="featured-action">
            <a href="{{ route('login') }}">
                Login to Explore All Books <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="welcome-section how-section" id="about">
        <div class="section-heading">
            <span>SIMPLE AND CONVENIENT</span>
            <h2>How BookStore Works</h2>
            <p>Getting your favorite books is simple.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">01</div>
                <i class="fa-solid fa-user-plus"></i>
                <h3>Create Account</h3>
                <p>Register and get access to your personal bookstore account.</p>
            </div>

            <div class="step-card">
                <div class="step-number">02</div>
                <i class="fa-solid fa-magnifying-glass"></i>
                <h3>Discover Books</h3>
                <p>Browse available books and choose what you love.</p>
            </div>

            <div class="step-card">
                <div class="step-number">03</div>
                <i class="fa-solid fa-cart-shopping"></i>
                <h3>Purchase Books</h3>
                <p>Add books to your cart and complete your checkout.</p>
            </div>

            <div class="step-card">
                <div class="step-number">04</div>
                <i class="fa-solid fa-book-open-reader"></i>
                <h3>Enjoy Reading</h3>
                <p>Find your purchased books in your My Books account.</p>
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="welcome-cta">
        <div>
            <span>YOUR NEXT CHAPTER STARTS HERE</span>
            <h2>Ready to Discover Something New?</h2>
            <p>Join BookStore today and make every page count.</p>
        </div>

        <a href="{{ route('register') }}">
            Create Your Account <i class="fa-solid fa-arrow-right"></i>
        </a>
    </section>

    <!-- FOOTER -->
    <footer class="welcome-footer">
        <a href="/" class="welcome-logo">
            <i class="fa-solid fa-book-open"></i> BookStore
        </a>

        <p>Discover. Learn. Grow.</p>
        <small>© {{ date('Y') }} BookStore. All Rights Reserved.</small>
    </footer>

</div>

</body>
</html>
