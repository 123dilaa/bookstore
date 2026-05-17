<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::latest()->take(8)->get();
        return view('home', compact('books'));
    }
}
