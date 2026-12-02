<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Book;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request
class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
            'status' => 'active'
            ]);

            $items = $cart->items()->with('book')->get();

            return view('customer.cart.index', compact('items'));
    }
    public function store(Request $request)
    {
        $request->validate([
        'book_id' => 'required|exists:books,id',
        'quantity' => 'required|integer|min:1',
    ]);
    $book = Book::findOrFail($request->book_id);
    if ($request->quantity > $book->quantity) {
        return redirect()->back()->with('error', 'Not enough stock available.');
}
$cart = Cart::firstOrCreate([
    'user_id' => Auth::id(),
    'status' => 'active',
]);

$item = $cartItem::where('cart_id')
->where('book_id',book_id)
->first();

if($item){

CartItem::create([
    'cart_id' => $cart->id,
    'book_id' => $request->book_id,
    'quantity' => $request->quantity,
]);
}
return redirect()->route('cart.index')
->with('success','book added to cart successfully.');
}
}
