@extends('layouts.app')

@section('title', 'Tambah User')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">User manager</div>
        <h1 class="section-title">Tambah user baru</h1>
        <p class="section-lead">Form tambah user dipisah dari tabel agar layout tidak tabrakan.</p>
    </div>
    <a class="btn btn-secondary" href="/admin/users">Kembali ke daftar</a>
</div>

<div class="panel" style="max-width: 760px;">
    <form method="POST" action="/admin/users" class="form-grid">
        @csrf
        <div class="field">
            <label for="create-name">Nama</label>
            <input id="create-name" name="name" type="text" placeholder="Nama user" value="{{ old('name') }}" required>
        </div>
        <div class="field">
            <label for="create-email">Email</label>
            <input id="create-email" name="email" type="email" placeholder="email@domain.com" value="{{ old('email') }}" required>
        </div>
        <div class="field">
            <label for="create-password">Password</label>
            <input id="create-password" name="password" type="password" placeholder="Minimal 8 karakter" required>
        </div>
        <label class="badge" style="justify-content: start; gap: 10px; width: fit-content">
            <input type="checkbox" name="is_admin" value="1" {{ old('is_admin') ? 'checked' : '' }} style="width: auto; box-shadow: none; margin: 0;">
            Jadikan admin
        </label>
        <div class="hero-actions">
            <button class="btn btn-primary" type="submit">Simpan User</button>
            <a class="btn btn-secondary" href="/admin/users">Batal</a>
        </div>
    </form>
</div>
@endsection
