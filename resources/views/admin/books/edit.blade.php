@extends('layouts.app')

@section('content')
<div class="panel" style="max-width: 760px; margin: 0 auto">
    <div class="hero-kicker">Edit book</div>
    <h1 class="section-title">Edit buku</h1>
    <form method="POST" action="/admin/books/{{ $book->id }}" class="form-grid" style="margin-top: 18px" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="title">Title</label>
            <input id="title" name="title" value="{{ $book->title }}" placeholder="Title">
        </div>
        <div class="field">
            <label for="author">Author</label>
            <input id="author" name="author" value="{{ $book->author }}" placeholder="Author">
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Description">{{ $book->description }}</textarea>
        </div>
        <div class="field">
            <label for="price">Price</label>
            <input id="price" name="price" value="{{ $book->price }}" placeholder="Price">
        </div>
        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">--Kategori--</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected($book->category_id == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="stock">Stock</label>
            <input id="stock" name="stock" value="{{ $book->stock }}" placeholder="Stock">
        </div>
        <div class="field">
            <label for="image">Cover Image</label>
            @if($book->image_path)
                <img src="{{ asset('storage/' . $book->image_path) }}" alt="{{ $book->title }}" style="width: 160px; aspect-ratio: 4/5; object-fit: cover; border-radius: 14px; border: 1px solid rgba(20, 32, 51, 0.1)">
            @endif
            <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp">
            <label class="badge" style="justify-content: start; gap: 10px; width: fit-content">
                <input type="checkbox" name="remove_image" value="1" style="width: auto; box-shadow: none; margin: 0;">
                Hapus cover saat disimpan
            </label>
            <p class="muted" style="margin: 0">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
        </div>
        <button class="btn btn-primary" type="submit">Update</button>
    </form>
</div>
@endsection
