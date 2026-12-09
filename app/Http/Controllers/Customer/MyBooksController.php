<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class MyBooksController extends Controller
{
    public function index()
    {
        $books = DB::table('user_books')
            ->join('books', 'user_books.book_id', '=', 'books.id')
            ->where('user_books.user_id', auth()->id())
            ->select(
                'books.id',
                'books.title',
                'books.author',
                'user_books.quantity',
                'user_books.purchased_at'
            )
            ->orderBy('user_books.purchased_at', 'desc')
            ->get();

        return view('customer.my_books.index', compact('books'));
    }
}
