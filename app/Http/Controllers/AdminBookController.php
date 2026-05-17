<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class AdminBookController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || !auth()->user()->is_admin) {
                abort(403, 'Unauthorized.');
            }
            return $next($request);
        });
    }
    public function index()
    {
        $books = Book::with('category')->paginate(20);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'author' => 'nullable',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('books', 'public');
        }

        unset($data['image']);

        Book::create($data);
        return redirect('/admin/books')->with('success','Buku dibuat');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('admin.books.edit', compact('book','categories'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required',
            'author' => 'nullable',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'stock' => 'integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        if (!empty($data['remove_image']) && $book->image_path) {
            Storage::disk('public')->delete($book->image_path);
            $data['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            if ($book->image_path) {
                Storage::disk('public')->delete($book->image_path);
            }
            $data['image_path'] = $request->file('image')->store('books', 'public');
        }

        unset($data['image'], $data['remove_image']);

        $book->update($data);
        return redirect('/admin/books')->with('success','Buku diperbarui');
    }

    public function destroy(Book $book)
    {
        if ($book->image_path) {
            Storage::disk('public')->delete($book->image_path);
        }
        $book->delete();
        return redirect('/admin/books')->with('success','Buku dihapus');
    }
}
