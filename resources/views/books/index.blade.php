@extends('layouts.app')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Browse library</div>
        <h1 class="section-title">Temukan buku yang cocok buat mood kamu.</h1>
        <p class="section-lead">Cari berdasarkan judul atau author, lalu langsung masuk ke keranjang.</p>
    </div>
</div>

<div class="panel" style="margin-bottom: 22px">
    <form method="GET" action="/books" class="hero-actions">
        <input name="q" value="{{ $q ?? '' }}" placeholder="Cari buku, author, atau vibe tertentu" style="flex: 1; min-width: 240px">
        <button class="btn btn-primary" type="submit">Cari</button>
    </form>
</div>

<div class="card-grid card-grid--books">
    @foreach($books as $book)
        <article class="book-card">
            @if($book->image_path)
                <img class="book-card__cover" src="{{ asset('storage/' . $book->image_path) }}" alt="{{ $book->title }}" style="object-fit: cover; width: 100%;">
            @else
                <div class="book-card__cover">{{ strtoupper(substr($book->title, 0, 2)) }}</div>
            @endif
            <span class="badge badge--brand" style="margin-bottom: 12px">{{ $book->category?->name ?? 'Best seller' }}</span>
            <h3>{{ $book->title }}</h3>
            <div class="muted">{{ $book->author }}</div>
            <div class="price">Rp {{ number_format($book->price,0,',','.') }}</div>
            <div class="hero-actions">
                <a class="btn btn-secondary" href="/books/{{ $book->id }}">Detail</a>
                <form method="POST" action="/cart/add/{{ $book->id }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">Tambah</button>
                </form>
            </div>
        </article>
    @endforeach
</div>

<div style="margin-top: 24px">{{ $books->withQueryString()->links() }}</div>
@endsection
