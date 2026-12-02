<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Customer\BookController as CustomerBookController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\WalletController;
use App\Http\Controllers\Customer\OrderController;


Route::get('/books', [CustomerBookController::class, 'index']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth')->group(function () {
Route::post('/logout', [AuthController::class, 'logout']);
Route::resource('/admin/books', AdminBookController::class);
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart', [CartController::class, 'store']);
Route::post('/checkout', [CheckoutController::class, 'checkout']);
Route::get('/wallet', [WalletController::class, 'index']);
Route::post('/wallet/deposit', [WalletController::class, 'deposit']);
Route::get('/my-orders', [OrderController::class, 'index']);
});


Route::get('/', function () {
    return view('welcome');
});
