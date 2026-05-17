@extends('layouts.app')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Order tracking</div>
        <h1 class="section-title">Pesanan Saya</h1>
        <p class="section-lead">Lihat semua order kamu, metode pembayaran, dan posisi prosesnya.</p>
    </div>
</div>

@if($orders->isEmpty())
    <div class="panel">
        <h2>Belum ada pesanan</h2>
        <p class="muted">Saat kamu checkout, pesanan akan muncul di sini lengkap dengan statusnya.</p>
        <a class="btn btn-primary" href="/books">Belanja dulu</a>
    </div>
@else
    <div class="card-grid" style="gap: 16px">
        @foreach($orders as $order)
            <article class="order-card">
                <div class="split" style="justify-content: space-between; align-items: start">
                    <div>
                        <div class="meta-row">
                            <strong>#{{ $order->id }}</strong>
                            <span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                            <span class="badge badge--info">{{ strtoupper($order->payment_method) }}</span>
                        </div>
                        <div class="muted" style="margin-top: 6px">{{ $order->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <div class="price" style="margin: 0">Rp {{ number_format($order->total,0,',','.') }}</div>
                </div>

                <div class="timeline" style="margin-top: 16px">
                    @php
                        $steps = ['pending', 'confirmed', 'processing', 'shipped', 'completed'];
                        $reached = array_search($order->status, $steps);
                    @endphp
                    @foreach($steps as $index => $step)
                        <div class="timeline__item {{ $reached !== false && $index <= $reached ? 'is-active' : '' }}">
                            <span class="timeline__dot"></span>
                            <span>{{ ucfirst($step) }}</span>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top: 16px">
                    <div class="muted" style="margin-bottom: 10px">Items</div>
                    <div class="card-grid" style="gap: 10px">
                        @foreach($order->items as $item)
                            <div class="notice" style="display:flex;justify-content:space-between;gap:12px;align-items:center">
                                <div>{{ $item->book->title }} x {{ $item->quantity }}</div>
                                <div class="muted">Rp {{ number_format($item->price * $item->quantity,0,',','.') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection