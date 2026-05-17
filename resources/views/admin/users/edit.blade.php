@extends('layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">User manager</div>
        <h1 class="section-title">Edit user #{{ $user->id }}</h1>
        <p class="section-lead">Update profil user dari halaman terpisah supaya lebih nyaman.</p>
    </div>
    <a class="btn btn-secondary" href="/admin/users">Kembali ke daftar</a>
</div>

<div class="panel" style="max-width: 760px;">
    <form method="POST" action="/admin/users/{{ $user->id }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="edit-name">Nama</label>
            <input id="edit-name" name="name" type="text" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="field">
            <label for="edit-email">Email</label>
            <input id="edit-email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="field">
            <label for="edit-password">Password baru</label>
            <input id="edit-password" name="password" type="password" placeholder="Kosongkan jika tidak diubah">
        </div>
        <label class="badge" style="justify-content: start; gap: 10px; width: fit-content">
            <input type="checkbox" name="is_admin" value="1" {{ old('is_admin', $user->is_admin) ? 'checked' : '' }} style="width: auto; box-shadow: none; margin: 0;">
            Admin
        </label>
        <div class="hero-actions">
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            <a class="btn btn-secondary" href="/admin/users">Batal</a>
        </div>
    </form>

    @if(auth()->id() !== $user->id)
        <form method="POST" action="/admin/users/{{ $user->id }}" style="margin-top: 14px" onsubmit="return confirm('Hapus user ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" type="submit">Hapus User</button>
        </form>
    @endif
</div>
@endsection
