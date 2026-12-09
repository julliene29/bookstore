<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id(),
            'status' => 'active'
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('book_id', $book->id)
            ->first();

        $currentQuantity = $item ? $item->quantity : 0;

        if ($currentQuantity + $request->quantity > $book->quantity) {
            return back()->with('error', 'Not enough books in stock.');
        }

        if ($item) {
            $item->increment('quantity', $request->quantity);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'book_id' => $book->id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Book added to cart.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', Auth::id())
            ->where('status', 'active')
            ->first();

        if (!$cart) {
            return back()->with('error', 'Cart not found.');
        }

        $item = CartItem::where('cart_id', $cart->id)
            ->where('id', $id)
            ->firstOrFail();

        $book = Book::findOrFail($item->book_id);

        if ($request->quantity > $book->quantity) {
            return back()->with('error', 'Not enough books in stock.');
        }

        $item->update([
            'quantity' => $request->quantity
        ]);

        return back()->with('success', 'Cart updated successfully.');
    }

    public function destroy($id)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('status', 'active')
            ->first();

        if (!$cart) {
            return back()->with('error', 'Cart not found.');
        }

        CartItem::where('cart_id', $cart->id)
            ->where('id', $id)
            ->delete();

        return back()->with('success', 'Book removed from cart.');
    }
}