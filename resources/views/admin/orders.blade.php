@extends('layouts.app')

@section('content')
<div class="section-head">
    <div>
        <div class="hero-kicker">Orders control</div>
        <h1 class="section-title">Kelola pesanan dan status pengirimannya.</h1>
    </div>
</div>

<div class="card-grid" style="gap: 14px">
    @forelse($orders as $order)
        <div class="order-card">
            <div class="split" style="justify-content: space-between; align-items: start">
                <div>
                    <div class="meta-row">
                        <strong>#{{ $order->id }}</strong>
                        <span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        <span class="badge badge--info">{{ strtoupper($order->payment_method) }}</span>
                    </div>
                    <div class="muted" style="margin-top: 6px">{{ $order->user?->name ?? 'Guest' }} • {{ $order->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="price" style="margin: 0">Rp {{ number_format($order->total,0,',','.') }}</div>
            </div>

            <div class="timeline" style="margin-top: 16px">
                @php
                    $steps = ['pending', 'confirmed', 'processing', 'shipped', 'completed'];
                    $reached = array_search($order->status, $steps);
                @endphp
                @foreach($steps as $index => $stage)
                    <div class="timeline__item {{ $reached !== false && $index <= $reached ? 'is-active' : '' }}">
                        <span class="timeline__dot"></span>
                        <span>{{ ucfirst($stage) }}</span>
                    </div>
                @endforeach
            </div>

            <div style="margin-top: 16px">
                <div class="muted" style="margin-bottom: 10px">Items</div>
                <div class="card-grid" style="gap: 10px">
                    @foreach($order->items as $it)
                        <div class="notice" style="display:flex;justify-content:space-between;gap:12px;align-items:center">
                            <div>{{ $it->book->title }} x {{ $it->quantity }}</div>
                            <div class="muted">Rp {{ number_format($it->price * $it->quantity,0,',','.') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <form method="POST" action="/admin/orders/{{ $order->id }}/status" class="hero-actions" style="margin-top: 16px; align-items: end">
                @csrf
                <div class="field" style="flex: 1; min-width: 240px">
                    <label for="status-{{ $order->id }}">Ubah status</label>
                    <select id="status-{{ $order->id }}" name="status">
                        @foreach(['pending','confirmed','processing','shipped','completed','cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </form>
        </div>
    @empty
        <div class="panel">
            <div class="notice">
                Belum ada order masuk.
            </div>
        </div>
    @endforelse
</div>

<div style="margin-top: 24px">{{ $orders->links() }}</div>
@endsection
