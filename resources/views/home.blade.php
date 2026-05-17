@extends('layouts.app')

@section('content')
<div class="hero">
    <div class="hero-card">
        <div class="hero-kicker">New drop</div>
        <h1 class="hero-title">Buku shop tempat jual beli buku yang sangat mudah</h1>
        <p class="hero-copy">Cari, simpan ke keranjang, pilih pembayaran QRIS / transfer / tunai, lalu pantau status order kamu sampai selesai.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/books">Mulai eksplor</a>
            <a class="btn btn-secondary" href="/cart">Lihat keranjang</a>
        </div>
    </div>

    <div class="hero-aside">
        <div class="mini-panel">
            <div class="badge badge--brand" style="margin-bottom: 12px">Fast checkout</div>
            <h3 style="font-size: 1.45rem; margin-bottom: 8px">Login, checkout, tracking.</h3>
            <p style="margin: 0; color: rgba(255,255,255,0.78)">Alur belanja sangat mudah dan efesien</p>
        </div>
        <div class="mini-panel mini-panel--soft">
            <div class="meta-row">
                <span class="badge">QRIS</span>
                <span class="badge">Transfer</span>
                <span class="badge">Tunai</span>
            </div>
            <p style="margin: 14px 0 0">Pilihan pembayaran ditampilkan langsung di checkout.</p>
        </div>
    </div>
</div>

<div class="section-head" style="margin-top: 28px">
    <div>
        <h2 class="section-title">Recent books</h2>
        <p class="section-lead">Pilihan buku terbaru yang langsung bisa kamu checkout.</p>
    </div>
    <a class="btn btn-secondary" href="/books">Lihat semua</a>
</div>

<div class="card-grid card-grid--books">
@foreach($books as $book)
    <article class="book-card">
        @if($book->image_path)
            <img class="book-card__cover" src="{{ asset('storage/' . $book->image_path) }}" alt="{{ $book->title }}" style="object-fit: cover; width: 100%;">
        @else
            <div class="book-card__cover">{{ strtoupper(substr($book->title, 0, 2)) }}</div>
        @endif
        <h3>{{ $book->title }}</h3>
        <div class="muted">{{ $book->author }}</div>
        <div class="price">Rp {{ number_format($book->price,0,',','.') }}</div>
        <a class="btn btn-primary" href="/books/{{ $book->id }}">Detail</a>
    </article>
@endforeach
</div>
@endsection
