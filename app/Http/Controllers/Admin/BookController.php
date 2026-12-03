<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
  public function index()
{



$books = Book::where('quantity','>',0)->get();

return redirect()->route('admin.books.index', compact('books'));
}
}