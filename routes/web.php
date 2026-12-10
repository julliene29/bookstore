
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Book;

use App\Http\Controllers\Auth\AuthController;

use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SettingsController;

use App\Http\Controllers\Customer\BookController as CustomerBookController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\WalletController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\MyBooksController;


// =====================================
// HOME PAGE - PUBLIC
// =====================================

Route::get('/', function () {
    $books = Book::where('quantity', '>', 0)
        ->latest()
        ->take(4)
        ->get();

    return view('welcome', compact('books'));
})->name('home');


// =====================================
// AUTHENTICATION
// =====================================

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.submit');


// =====================================
// PUBLIC BOOKS
// =====================================

Route::get('/books', [CustomerBookController::class, 'index'])
    ->name('books.index');


// =====================================
// LOGGED-IN USERS
// =====================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Customer Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::post('/cart/{id}/update', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');


    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'show'])
        ->name('checkout.show');

    Route::post('/checkout', [CheckoutController::class, 'checkout'])
        ->name('checkout');


    // Wallet
    Route::get('/wallet', [WalletController::class, 'index'])
        ->name('wallet.index');

    Route::post('/wallet/deposit', [WalletController::class, 'deposit'])
        ->name('wallet.deposit');


    // Customer Books and Orders
    Route::get('/my-books', [MyBooksController::class, 'index'])
        ->name('my-books.index');

    Route::get('/my-orders', [OrderController::class, 'index'])
        ->name('my-orders.index');


    // =====================================
    // ADMIN
    // =====================================

    Route::middleware('admin')->group(function () {

        Route::get('/admin', [DashboardController::class, 'index'])
            ->name('admin.dashboard');

        Route::resource('/admin/books', AdminBookController::class)
            ->names('admin.books');

        Route::get('/admin/orders', [AdminOrderController::class, 'index'])
            ->name('admin.orders.index');

        Route::get('/admin/users', [AdminUserController::class, 'index'])
            ->name('admin.users.index');

        Route::get('/admin/settings', [SettingsController::class, 'index'])
            ->name('admin.settings.index');
    });

});
