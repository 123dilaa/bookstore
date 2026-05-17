@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Category manager</div>
        <h1 class="section-title">Tambah kategori baru</h1>
        <p class="section-lead">Halaman tambah dipisah dari tabel agar lebih clean.</p>
    </div>
    <a class="btn btn-secondary" href="/admin/categories">Kembali ke daftar</a>
</div>

<div class="panel" style="max-width: 760px;">
    <form method="POST" action="/admin/categories" class="form-grid">
        @csrf
        <div class="field">
            <label for="category-name">Nama kategori</label>
            <input id="category-name" name="name" type="text" placeholder="Contoh: Fiksi, Bisnis, Self-Help" value="{{ old('name') }}" required>
        </div>

        <div class="hero-actions">
            <button class="btn btn-primary" type="submit">Simpan Kategori</button>
            <a class="btn btn-secondary" href="/admin/categories">Batal</a>
        </div>
    </form>
</div>
@endsection
