<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Customer\BookController as CustomerBookController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\WalletController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\SettingsController;






Route::get('/books', [CustomerBookController::class, 'index'])
->name('books.index');
Route::get('/register', [AuthController::class, 'showRegister'])
->name('register')  ;                                                 
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
Route::post('/logout', [AuthController::class, 'logout']);
Route::resource('/admin/books', AdminBookController::class)->names('books');
Route::get('/admin/orders', [AdminOrderController::class, 'index'])
    ->name('admin.orders.index');
Route::get('/cart', [CartController::class, 'index'])
->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])
->name('cart.store');
Route::get('/admin/users', [AdminUserController::class, 'index'])
    ->name('admin.users.index');
    Route::get('/admin/settings', [SettingsController::class, 'index'])
    ->name('admin.settings.index');
Route::post('/checkout', [CheckoutController::class, 'checkout']);
Route::get('/wallet', [WalletController::class, 'index']);
Route::post('/wallet/deposit', [WalletController::class, 'deposit']);
Route::get('/my-orders', [OrderController::class, 'index']);
Route::get('/admin', [DashboardController::class, 'index'])
->name('admin.dashboard');
});


Route::get('/', function () {
    return view('welcome');
});
