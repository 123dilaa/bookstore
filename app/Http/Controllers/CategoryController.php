<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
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

    public function index(Request $request)
    {
        $q = $request->query('q');

        $categories = Category::when($q, function ($query, $q) {
            $query->where('name', 'like', "%{$q}%");
        })->latest()->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Category::create($request->only('name'));

        return redirect('/admin/categories')->with('success','Kategori dibuat');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category->update($request->only('name'));

        return redirect('/admin/categories')->with('success','Kategori diperbarui');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->back()->with('success','Kategori dihapus');
    }
}
