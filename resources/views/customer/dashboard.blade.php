
@extends('layouts.customer')

@section('content')

<div class="customer-home">

    <div class="customer-welcome">
        <div>
            <span class="welcome-label">CUSTOMER DASHBOARD</span>
            <h1>Welcome back, {{ Auth::user()->name }}!</h1>
            <p>Manage your books, orders and wallet from one place.</p>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-book-open"></i>
        </div>
    </div>

    <div class="customer-home-heading">
        <h2>My Account</h2>
        <p>Quick access to your account activities.</p>
    </div>

    <div class="customer-home-cards">

        <div class="customer-home-card">
            <div class="customer-card-icon purple-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <h3>My Cart</h3>
            <p>View and manage the books you have selected.</p>
            <a href="{{ route('cart.index') }}">
                View Cart <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="customer-home-card">
            <div class="customer-card-icon blue-icon">
                <i class="fa-solid fa-book"></i>
            </div>
            <h3>My Books</h3>
            <p>Find and access all your purchased books.</p>
            <a href="{{ route('my-books.index') }}">
                View My Books <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="customer-home-card">
            <div class="customer-card-icon green-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <h3>My Wallet</h3>
            <p>Check your available balance and transactions.</p>
            <a href="{{ route('wallet.index') }}">
                View Wallet <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="customer-home-card">
            <div class="customer-card-icon orange-icon">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <h3>My Orders</h3>
            <p>Track and review your previous orders.</p>
            <a href="{{ url('/my-orders') }}">
                View Orders <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

    </div>

</div>

@endsection
