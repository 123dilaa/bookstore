@extends('layouts.app')

@section('content')
<div class="split--orders">
	<div class="hero-card">
		@if($book->image_path)
			<img src="{{ asset('storage/' . $book->image_path) }}" alt="{{ $book->title }}" style="width: 100%; max-width: 260px; aspect-ratio: 4/5; object-fit: cover; border-radius: 18px; margin-bottom: 18px; border: 1px solid rgba(20, 32, 51, 0.1)">
		@else
			<div class="book-card__cover" style="max-width: 260px; margin-bottom: 18px">{{ strtoupper(substr($book->title, 0, 2)) }}</div>
		@endif
		<div class="hero-kicker">Book detail</div>
		<h1 class="hero-title" style="max-width: 11ch">{{ $book->title }}</h1>
		<div class="meta-row" style="margin: 10px 0 18px">
			<span class="badge badge--brand">{{ $book->category?->name ?? 'Novel' }}</span>
			<span class="badge">{{ $book->author }}</span>
		</div>
		<p class="hero-copy">{{ $book->description }}</p>
		<div class="price">Rp {{ number_format($book->price,0,',','.') }}</div>
		<form method="POST" action="/cart/add/{{ $book->id }}">
			@csrf
			<button class="btn btn-primary" type="submit">Tambah ke Keranjang</button>
		</form>
	</div>

	<div class="panel">
		<h2>Kenapa buku ini menarik</h2>
		<div class="timeline">
			<div class="timeline__item is-active"><span class="timeline__dot"></span><span>Desain card yang clean dan nyaman dibaca.</span></div>
			<div class="timeline__item is-active"><span class="timeline__dot"></span><span>Langsung masuk cart tanpa ribet.</span></div>
			<div class="timeline__item"><span class="timeline__dot"></span><span>Order bisa kamu pantau di Pesanan Saya.</span></div>
		</div>
	</div>
</div>
@endsection
