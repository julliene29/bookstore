<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Show checkout page
    public function show()
    {
        $userId = auth()->id();

        $cart = DB::table('carts')
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->first();

        if (!$cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $items = DB::table('cart_items')
            ->join('books', 'cart_items.book_id', '=', 'books.id')
            ->where('cart_items.cart_id', $cart->id)
            ->select(
                'cart_items.id',
                'cart_items.quantity',
                'books.title',
                'books.author',
                'books.price'
            )
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $total = $items->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        $wallet = DB::table('wallets')
            ->where('user_id', $userId)
            ->first();

        return view('customer.checkout.index', compact(
            'items',
            'total',
            'wallet'
        ));
    }

    // Complete checkout
    public function checkout(Request $request)
    {
        $userId = auth()->id();

        $result = DB::transaction(function () use ($userId) {

            $cart = DB::table('carts')
                ->where('user_id', $userId)
                ->where('status', 'active')
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                return ['error' => 'Your cart is empty.'];
            }

            $items = DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->get();

            if ($items->isEmpty()) {
                return ['error' => 'Your cart is empty.'];
            }

            $total = 0;
            $books = [];

            // Check book availability and calculate total
            foreach ($items as $item) {

                $book = DB::table('books')
                    ->where('id', $item->book_id)
                    ->lockForUpdate()
                    ->first();

                if (!$book || $book->quantity < $item->quantity) {
                    return [
                        'error' => 'Some books are out of stock or have insufficient quantity.'
                    ];
                }

                $subtotal = $book->price * $item->quantity;

                $total += $subtotal;

                $books[] = [
                    'book' => $book,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal
                ];
            }

            // Check wallet balance
            $wallet = DB::table('wallets')
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                return ['error' => 'Your wallet was not found.'];
            }

            if ($wallet->balance < $total) {
                return [
                    'error' => 'Insufficient wallet balance. Your balance is ' .
                        number_format($wallet->balance) . ' RWF, but your cart total is ' .
                        number_format($total) . ' RWF. Please remove a book or deposit money.'
                ];
            }

            // Create order
            $orderNumber = 'ORD-' . strtoupper(Str::random(10));

            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'status' => 'completed',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Save order items and update books
            foreach ($books as $item) {

                $book = $item['book'];
                $quantity = $item['quantity'];

                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                    'unit_price' => $book->price,
                    'subtotal' => $item['subtotal'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                DB::table('books')
                    ->where('id', $book->id)
                    ->decrement('quantity', $quantity);

                // Add purchased books to customer's library
                $userBook = DB::table('user_books')
                    ->where('user_id', $userId)
                    ->where('book_id', $book->id)
                    ->first();

                if ($userBook) {

                    DB::table('user_books')
                        ->where('id', $userBook->id)
                        ->increment('quantity', $quantity);

                    DB::table('user_books')
                        ->where('id', $userBook->id)
                        ->update([
                            'purchased_at' => now(),
                            'updated_at' => now()
                        ]);

                } else {

                    DB::table('user_books')->insert([
                        'user_id' => $userId,
                        'book_id' => $book->id,
                        'quantity' => $quantity,
                        'purchased_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            // Deduct money from wallet
            DB::table('wallets')
                ->where('id', $wallet->id)
                ->decrement('balance', $total);

            // Record wallet transaction
            DB::table('wallet_transactions')->insert([
                'wallet_id' => $wallet->id,
                'type' => 'debit',
                'amount' => $total,
                'description' => 'Payment for order ' . $orderNumber,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Clear cart only after successful payment
            DB::table('cart_items')
                ->where('cart_id', $cart->id)
                ->delete();

            DB::table('carts')
                ->where('id', $cart->id)
                ->delete();

            return ['success' => $orderNumber];
        });

        // If checkout fails, preserve cart items
        if (isset($result['error'])) {
            return redirect()->route('cart.index')
                ->with('error', $result['error']);
        }

        // Successful checkout
        return redirect('/my-orders')
            ->with(
                'success',
                'Your order was completed successfully! Order: ' . $result['success']
            );
    }
}
