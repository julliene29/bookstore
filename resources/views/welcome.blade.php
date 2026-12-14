
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BookStore | Discover Your Next Favorite Book</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #f8f8fc;
            color: #201d35;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        /* NAVBAR */

        .navbar {
            background: white;
            padding: 18px 0;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            font-size: 25px;
            font-weight: 800;
            color: #5b3cc4;
        }

        .logo i {
            margin-right: 7px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: #39364d;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-links a:hover {
            color: #5b3cc4;
        }

        .nav-buttons {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 11px 22px;
            border-radius: 7px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            transition: .3s;
            cursor: pointer;
        }

        .btn-outline {
            border: 1px solid #5b3cc4;
            color: #5b3cc4;
        }

        .btn-primary {
            background: #5b3cc4;
            color: white;
            border: 1px solid #5b3cc4;
        }

        .btn-primary:hover {
            background: #452ba5;
        }

        .btn-outline:hover {
            background: #5b3cc4;
            color: white;
        }

        /* HERO */

        .hero {
            padding: 90px 0;
            background: linear-gradient(120deg, #eeeaff, #f8f6ff);
            overflow: hidden;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 50px;
        }

        .hero-text .tag {
            color: #5b3cc4;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .hero-text h1 {
            font-size: 52px;
            line-height: 1.2;
            margin-bottom: 22px;
            color: #211b42;
        }

        .hero-text h1 span {
            color: #6847d5;
        }

        .hero-text p {
            color: #716d82;
            line-height: 1.9;
            font-size: 15px;
            margin-bottom: 30px;
            max-width: 530px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .hero-image {
            min-height: 350px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .book-illustration {
            width: 290px;
            height: 350px;
            border-radius: 20px;
            background: linear-gradient(145deg, #6040c5, #30205f);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            box-shadow: 20px 25px 50px rgba(55,35,120,.25);
            transform: rotate(-5deg);
        }

        .book-illustration i {
            font-size: 110px;
            margin-bottom: 25px;
        }

        .book-illustration h2 {
            font-size: 26px;
        }

        .book-illustration p {
            color: #ddd3ff;
            margin-top: 10px;
        }

        .floating-icon {
            position: absolute;
            background: white;
            color: #5b3cc4;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
            font-size: 25px;
        }

        .floating-one {
            top: 20px;
            right: 20px;
        }

        .floating-two {
            bottom: 20px;
            left: 5px;
        }

        /* BENEFITS */

        .benefits {
            background: white;
            padding: 35px 0;
        }

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .benefit i {
            background: #eeeaff;
            color: #5b3cc4;
            padding: 16px;
            border-radius: 12px;
            font-size: 22px;
        }

        .benefit h3 {
            font-size: 15px;
        }

        .benefit p {
            font-size: 12px;
            color: #858197;
            margin-top: 4px;
        }

        /* SECTION GENERAL */

        .section {
            padding: 75px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading span {
            color: #6847d5;
            font-weight: 700;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin: 10px 0;
        }

        .section-heading p {
            color: #858197;
            font-size: 14px;
        }

        /* CATEGORIES */

        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .category-card {
            background: white;
            padding: 30px 15px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 5px 25px rgba(0,0,0,.04);
            transition: .3s;
        }

        .category-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 12px 30px rgba(91,60,196,.12);
        }

        .category-card i {
            font-size: 35px;
            color: #6847d5;
            margin-bottom: 17px;
        }

        .category-card h3 {
            font-size: 16px;
            margin-bottom: 7px;
        }

        .category-card p {
            color: #858197;
            font-size: 12px;
        }

        /* FEATURED BOOKS */

        .featured {
            background: #f0edfa;
        }

        .book-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .book-card {
            background: white;
            border-radius: 13px;
            padding: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,.04);
            transition: .3s;
        }

        .book-card:hover {
            transform: translateY(-6px);
        }

        .book-cover {
            height: 170px;
            background: linear-gradient(135deg, #eeeaff, #dcd2ff);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 17px;
        }

        .book-cover i {
            font-size: 60px;
            color: #6847d5;
        }

        .book-card h3 {
            font-size: 15px;
            margin-bottom: 6px;
        }

        .book-card .author {
            color: #858197;
            font-size: 12px;
            margin-bottom: 13px;
        }

        .book-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
        }

        .price {
            color: #5b3cc4;
            font-weight: 700;
            font-size: 15px;
        }

        .stock {
            color: #259b67;
            font-size: 11px;
        }

        .view-all {
            text-align: center;
            margin-top: 35px;
        }

        .empty-books {
            grid-column: 1 / -1;
            text-align: center;
            padding: 30px;
            color: #777;
        }

        /* HOW IT WORKS */

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .step-card {
            text-align: center;
            padding: 30px;
        }

        .step-number {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #eeeaff;
            color: #5b3cc4;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: 700;
            margin: auto auto 20px;
        }

        .step-card h3 {
            margin-bottom: 10px;
            font-size: 17px;
        }

        .step-card p {
            color: #858197;
            font-size: 13px;
            line-height: 1.8;
        }

        /* CTA */

        .cta {
            background: linear-gradient(120deg, #5b3cc4, #30205f);
            padding: 65px 20px;
            text-align: center;
            color: white;
            border-radius: 20px;
            margin-bottom: 70px;
        }

        .cta h2 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .cta p {
            color: #e3dcff;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .cta .btn {
            background: white;
            color: #5b3cc4;
        }

        /* FOOTER */

        footer {
            background: #211b42;
            color: white;
            padding: 45px 0 20px;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 35px;
        }

        .footer-content h3 {
            margin-bottom: 12px;
        }

        .footer-content p,
        .footer-content a {
            color: #c3bddb;
            font-size: 13px;
            line-height: 2;
        }

        .footer-bottom {
            border-top: 1px solid #40375f;
            padding-top: 20px;
            text-align: center;
            color: #aaa2c7;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .hero-content {
                grid-template-columns: 1fr 1fr;
            }

            .hero-text h1 {
                font-size: 40px;
            }

            .category-grid,
            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 650px) {
            .nav-content {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                gap: 13px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero {
                padding: 55px 0;
            }

            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 35px;
            }

            .hero-text p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-image {
                min-height: 300px;
            }

            .book-illustration {
                width: 230px;
                height: 280px;
            }

            .book-illustration i {
                font-size: 80px;
            }

            .benefit-grid,
            .steps-grid {
                grid-template-columns: 1fr;
            }

            .category-grid,
            .book-grid {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .cta h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <nav class="navbar">
        <div class="container nav-content">

            <a href="{{ route('home') }}" class="logo">
                <i class="fa-solid fa-book-open"></i> BookStore
            </a>

            <div class="nav-links">
                <a href="#home">Home</a>
                <a href="#categories">Categories</a>
                <a href="#featured">Featured Books</a>
                <a href="#about">About</a>
            </div>

            <div class="nav-buttons">
                @auth
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        SIGNUP
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        LOGIN
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Get Started</a>
                @endauth
            </div>

        </div>
    </nav>


    <!-- HERO -->
    <section class="hero" id="home">
        <div class="container hero-content">

            <div class="hero-text">

                <div class="tag">WELCOME TO BOOKSTORE</div>

                <h1>
                    Open a Book,<br>
                    <span>Open Your Mind.</span>
                </h1>

                <p>
                    Discover amazing books, explore new ideas and unlock
                    your imagination. Your next favorite book is waiting
                    for you here.
                </p>

                <div class="hero-buttons">
                   <a href="{{ route('login') }}" class="btn btn-primary">
                    Get Started
                </a>

                    <a href="{{ route('register') }}" class="btn btn-outline">
                        Create Account
                    </a>
                </div>

            </div>

            <div class="hero-image">

                <div class="book-illustration">
                    <i class="fa-solid fa-book-open"></i>
                    <h2>READ MORE</h2>
                    <p>Learn Something New</p>
                </div>

                <div class="floating-icon floating-one">
                    <i class="fa-solid fa-star"></i>
                </div>

                <div class="floating-icon floating-two">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>

            </div>

        </div>
    </section>


    <!-- BENEFITS -->
    <section class="benefits">
        <div class="container benefit-grid">

            <div class="benefit">
                <i class="fa-solid fa-book"></i>
                <div>
                    <h3>Quality Books</h3>
                    <p>Discover books worth reading.</p>
                </div>
            </div>

            <div class="benefit">
                <i class="fa-solid fa-wallet"></i>
                <div>
                    <h3>Easy Payments</h3>
                    <p>Pay conveniently using your wallet.</p>
                </div>
            </div>

            <div class="benefit">
                <i class="fa-solid fa-clock"></i>
                <div>
                    <h3>Easy Shopping</h3>
                    <p>Find and purchase books easily.</p>
                </div>
            </div>

        </div>
    </section>


    <!-- CATEGORIES -->
    <section class="section" id="categories">
        <div class="container">

            <div class="section-heading">
                <span>EXPLORE OUR COLLECTION</span>
                <h2>Browse Book Categories</h2>
                <p>Find something interesting in every category.</p>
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
                    <p>Explore the world of technology.</p>
                </div>

                <div class="category-card">
                    <i class="fa-solid fa-chart-line"></i>
                    <h3>Business</h3>
                    <p>Build your business knowledge.</p>
                </div>

                <div class="category-card">
                    <i class="fa-solid fa-book-open"></i>
                    <h3>Fiction</h3>
                    <p>Enjoy amazing stories.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- FEATURED BOOKS -->
    <section class="section featured" id="featured">
        <div class="container">

            <div class="section-heading">
                <span>OUR COLLECTION</span>
                <h2>Featured Books</h2>
                <p>Explore some of the books available in our bookstore.</p>
            </div>

            <div class="book-grid">

                @forelse($books as $book)

                    <div class="book-card">

                        <div class="book-cover">
                            <i class="fa-solid fa-book"></i>
                        </div>

                        <h3>{{ $book->title }}</h3>

                        <p class="author">
                            By {{ $book->author }}
                        </p>

                        <div class="book-bottom">
                            <span class="price">
                                {{ number_format($book->price) }} RWF
                            </span>

                            <span class="stock">
                                {{ $book->quantity }} available
                            </span>
                        </div>

                    </div>

                @empty

                    <div class="empty-books">
                        <i class="fa-solid fa-book-open"></i>
                        <h3>No Books Available Yet</h3>
                        <p>New books will appear here when they are added.</p>
                    </div>

                @endforelse

            </div>

            

        </div>
    </section>


    <!-- HOW IT WORKS -->
    <section class="section" id="about">
        <div class="container">

            <div class="section-heading">
                <span>SIMPLE AND EASY</span>
                <h2>How BookStore Works</h2>
                <p>Getting your favorite books is just a few steps away.</p>
            </div>

            <div class="steps-grid">

                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>Create an Account</h3>
                    <p>Register and get access to your personal bookstore account and wallet.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>Choose Your Books</h3>
                    <p>Explore available books and add your favorite ones to your cart.</p>
                </div>

                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>Checkout and Enjoy</h3>
                    <p>Complete your purchase using your wallet and find books in My Books.</p>
                </div>

            </div>
        </div>
    </section>


    <!-- CALL TO ACTION -->
    <div class="container">
        <section class="cta">

            <h2>Ready to Discover Your Next Book?</h2>

            <p>
                Join BookStore today and start exploring a world of knowledge.
            </p>

            <a href="{{ route('register') }}" class="btn">
                Join BookStore Now <i class="fa-solid fa-arrow-right"></i>
            </a>

        </section>
    </div>


    <!-- FOOTER -->
    <footer>
        <div class="container">

            <div class="footer-content">

                <div>
                    <h3><i class="fa-solid fa-book-open"></i> BookStore</h3>
                    <p>Your journey to knowledge starts with a book.</p>
                </div>

                <div>
                    <h3>Quick Links</h3>
                    <p><a href="{{ route('home') }}">Home</a></p>
                    <p>Browse Books</p>
                    <p><a href="{{ route('login') }}">Login</a></p>
                    <p><a href="{{ route('register') }}">Register</a></p>
                </div>

                <div>
                    <h3>Contact</h3>
                    <p><i class="fa-solid fa-envelope"></i> info@bookstore.com</p>
                    <p><i class="fa-solid fa-location-dot"></i> Rwanda</p>
                </div>

            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} BookStore. All Rights Reserved.
            </div>

        </div>
    </footer>

</body>
</html>
