<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $books = Book::when($q, fn($query) => $query->where('title','like','%'.$q.'%')->orWhere('author','like','%'.$q.'%'))
            ->with('category')
            ->paginate(12);
        return view('books.index', compact('books','q'));
    }

    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }
}
