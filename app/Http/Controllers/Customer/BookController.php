<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    function index()
    {
        $books = Book::where('quantity', '>', 0)->get();
        return view('customer.books.index', compact('books'));
    }
}
