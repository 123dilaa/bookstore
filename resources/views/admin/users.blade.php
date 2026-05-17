@extends('layouts.app')

@section('title', 'Admin Users')

@section('content')
@php($totalUsers = $users->total())

<div class="section-head">
    <div>
        <div class="hero-kicker">User manager</div>
        <h1 class="section-title">Daftar user admin panel.</h1>
        <p class="section-lead">Form tambah dan edit dipisah ke halaman sendiri biar layout lebih clean.</p>
    </div>
    <div class="hero-actions">
        <div class="badge badge--brand">{{ $totalUsers }} users</div>
        <a class="btn btn-primary" href="/admin/users/create">Tambah User</a>
    </div>
</div>

<div class="panel">
    <div class="section-head">
        <div>
            <h2 class="section-title" style="font-size: 1.6rem">Daftar user</h2>
            <p class="section-lead">Kelola user dari tabel ini tanpa nabrak dengan form.</p>
        </div>
        <form method="GET" action="/admin/users" style="display:flex; gap:10px; align-items:center">
            <input name="q" type="search" placeholder="Cari nama atau email..." value="{{ request('q') }}" style="min-width:220px;">
            <button class="btn btn-secondary" type="submit">Cari</button>
            <a class="btn" href="/admin/users">Reset</a>
        </form>
    </div>

    @if($users->isEmpty())
        <div class="notice">Belum ada user terdaftar.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->is_admin ? 'badge--info' : 'badge--brand' }}">
                                    {{ $user->is_admin ? 'Admin' : 'Customer' }}
                                </span>
                            </td>
                            <td>
                                <div class="hero-actions">
                                    <a class="btn btn-secondary btn-sm" href="/admin/users/{{ $user->id }}/edit">Edit</a>
                                    @if(auth()->id() !== $user->id)
                                        <form method="POST" action="/admin/users/{{ $user->id }}" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                        </form>
                                    @else
                                        <span class="badge">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
    <div style="margin-top: 18px">{{ $users->appends(request()->query())->links() }}</div>
</div>
@endsection