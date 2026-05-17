@extends('layouts.app')

@section('content')
<div class="panel" style="max-width: 760px; margin: 0 auto">
    <div class="hero-kicker">Create book</div>
    <h1 class="section-title">Tambah buku baru</h1>
    <form method="POST" action="/admin/books" class="form-grid" style="margin-top: 18px" enctype="multipart/form-data">
        @csrf
        <div class="field">
            <label for="title">Title</label>
            <input id="title" name="title" placeholder="Title">
        </div>
        <div class="field">
            <label for="author">Author</label>
            <input id="author" name="author" placeholder="Author">
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Description"></textarea>
        </div>
        <div class="field">
            <label for="price">Price</label>
            <input id="price" name="price" placeholder="Price">
        </div>
        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">--Kategori--</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="stock">Stock</label>
            <input id="stock" name="stock" placeholder="Stock" value="0">
        </div>
        <div class="field">
            <label for="image">Cover Image</label>
            <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp">
            <p class="muted" style="margin: 0">Format: JPG, PNG, WEBP. Maksimal 2MB.</p>
        </div>
        <button class="btn btn-primary" type="submit">Save</button>
    </form>
</div>
@endsection
