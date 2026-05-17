@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Category manager</div>
        <h1 class="section-title">Edit kategori #{{ $category->id }}</h1>
        <p class="section-lead">Halaman edit dipisah dari tabel agar lebih nyaman dipakai.</p>
    </div>
    <a class="btn btn-secondary" href="/admin/categories">Kembali ke daftar</a>
</div>

<div class="panel" style="max-width: 760px;">
    <form method="POST" action="/admin/categories/{{ $category->id }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="category-name">Nama kategori</label>
            <input id="category-name" name="name" type="text" value="{{ old('name', $category->name) }}" required>
        </div>

        <div class="hero-actions">
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            <a class="btn btn-secondary" href="/admin/categories">Batal</a>
        </div>
    </form>

    <form method="POST" action="/admin/categories/{{ $category->id }}" style="margin-top: 14px" onsubmit="return confirm('Hapus kategori ini?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger" type="submit">Hapus Kategori</button>
    </form>
</div>
@endsection
