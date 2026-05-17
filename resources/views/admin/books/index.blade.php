@extends('layouts.app')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Book manager</div>
        <h1 class="section-title">Manage books</h1>
    </div>
    <a class="btn btn-primary" href="/admin/books/create">Tambah Buku</a>
</div>

<div class="panel">
    @if($books->isEmpty())
        <div class="notice">
            Belum ada buku yang ditambahkan.
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cover</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $b)
                        <tr>
                            <td>{{ $b->id }}</td>
                            <td>
                                @if($b->image_path)
                                    <img src="{{ asset('storage/' . $b->image_path) }}" alt="{{ $b->title }}" style="width: 56px; aspect-ratio: 4/5; object-fit: cover; border-radius: 10px; border: 1px solid rgba(20, 32, 51, 0.1)">
                                @else
                                    <span class="badge">No cover</span>
                                @endif
                            </td>
                            <td>{{ $b->title }}</td>
                            <td>{{ $b->author }}</td>
                            <td>{{ $b->category?->name ?? '-' }}</td>
                            <td>Rp {{ number_format($b->price,0,',','.') }}</td>
                            <td>
                                <div class="hero-actions">
                                    <a class="btn btn-secondary" href="/admin/books/{{ $b->id }}/edit">Edit</a>
                                    <form method="POST" action="/admin/books/{{ $b->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div style="margin-top: 24px">{{ $books->links() }}</div>
@endsection
