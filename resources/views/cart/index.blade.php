@extends('layouts.app')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Checkout time</div>
        <h1 class="section-title">Keranjang kamu</h1>
        <p class="section-lead">Pilih metode bayar, lanjut checkout, lalu pantau status pesanan dari halaman pesanan kamu.</p>
    </div>
    <div class="badge badge--brand">{{ count($items) }} item</div>
</div>

@if(empty($items))
    <div class="panel">
        <h2>Keranjang masih kosong</h2>
        <p class="muted">Browse buku dulu, lalu masukkan yang kamu suka ke keranjang.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/books">Lihat buku</a>
        </div>
    </div>
@else
    <div class="split--orders">
        <div class="panel">
            <div class="card-grid" style="gap: 14px">
                @foreach($items as $it)
                    <div class="order-card" style="padding: 16px; box-shadow: none">
                        <div class="split" style="justify-content: space-between; align-items: start">
                            <div>
                                <h3>{{ $it['book']->title }}</h3>
                                <div class="muted">{{ $it['book']->author }}</div>
                                <div class="meta-row" style="margin-top: 10px">
                                    <span class="badge">Qty {{ $it['qty'] }}</span>
                                    <span class="badge badge--info">Rp {{ number_format($it['book']->price,0,',','.') }} / item</span>
                                </div>
                            </div>
                            <form method="POST" action="/cart/remove/{{ $it['book']->id }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="panel">
            <h2>Ringkasan</h2>
            <p class="muted">Total belanja kamu</p>
            <div class="price">Rp {{ number_format($total,0,',','.') }}</div>

            @auth
                <form method="POST" action="/cart/checkout" class="form-grid" style="margin-top: 18px">
                    @csrf
                    <div class="field">
                        <label for="payment_method">Metode pembayaran</label>
                        <select id="payment_method" name="payment_method">
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer bank</option>
                            <option value="tunai" selected>Tunai</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" type="submit">Checkout sekarang</button>
                </form>
                <div class="notice" style="margin-top: 14px">
                    Setelah order masuk, kamu bisa lihat progresnya di <a href="/orders" style="color: var(--brand-strong); font-weight: 800">Pesanan Saya</a>.
                </div>
            @else
                <div class="notice" style="margin-top: 14px">
                    Login dulu biar pesanan tersimpan ke akun kamu.
                </div>
                <div class="hero-actions" style="margin-top: 14px">
                    <a class="btn btn-primary" href="/login?redirect=/cart">Login</a>
                    <a class="btn btn-secondary" href="/register?redirect=/cart">Register</a>
                </div>
            @endauth
        </div>
    </div>
@endif
@endsection
