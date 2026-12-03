<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $books = Book::count();
        $users = User::count();
        $orders = Order::count();

        $earnings = Order::where('status', 'completed')
                         ->sum('total_amount');

        $recentOrders = Order::with('user', 'items')
                             ->latest()
                             ->take(5)
                             ->get();

        return view('admin.dashboard', compact(
            'books',
            'users',
            'orders',
            'earnings',
            'recentOrders'
        ));
    }
}