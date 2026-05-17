@extends('layouts.app')

@section('title', 'Admin Categories')

@section('content')
@php($count = $categories->total())

<div class="section-head">
    <div>
        <div class="hero-kicker">Category manager</div>
        <h1 class="section-title">Daftar kategori.</h1>
        <p class="section-lead">Form tambah dan edit dipisah ke halaman sendiri supaya layout lebih rapi.</p>
    </div>
    <div class="hero-actions">
        <div class="badge badge--brand">{{ $count }} kategori</div>
        <a class="btn btn-primary" href="/admin/categories/create">Tambah Kategori</a>
    </div>
</div>

<div class="panel">
    <div class="section-head">
        <div>
            <h2 class="section-title" style="font-size: 1.6rem">Daftar kategori</h2>
            <p class="section-lead">Kelola kategori dari tabel ini tanpa tabrakan form.</p>
        </div>
        <form method="GET" action="/admin/categories" style="display:flex; gap:10px; align-items:center">
            <input name="q" type="search" placeholder="Cari kategori..." value="{{ request('q') }}" style="min-width:220px;">
            <button class="btn btn-secondary" type="submit">Cari</button>
            <a class="btn" href="/admin/categories">Reset</a>
        </form>
    </div>

    @if($categories->isEmpty())
        <div class="notice">Belum ada kategori yang dibuat.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td><div class="badge badge--info">{{ $cat->name }}</div></td>
                            <td>
                                <div class="hero-actions">
                                    <a class="btn btn-secondary btn-sm" href="/admin/categories/{{ $cat->id }}/edit">Edit</a>
                                    <form method="POST" action="/admin/categories/{{ $cat->id }}" onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div style="margin-top: 18px">{{ $categories->appends(request()->query())->links() }}</div>
</div>
@endsection