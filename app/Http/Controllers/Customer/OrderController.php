<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->join('books', 'order_items.book_id', '=', 'books.id')
                ->where('order_items.order_id', $order->id)
                ->select(
                    'books.title',
                    'books.author',
                    'order_items.quantity',
                    'order_items.unit_price',
                    'order_items.subtotal'
                )
                ->get();
        }

        return view('customer.orders.index', compact('orders'));
    }
}
