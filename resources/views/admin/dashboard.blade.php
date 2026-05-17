@extends('layouts.app')

@section('content')
<div class="admin-hero">
    <div class="admin-hero__copy panel">
        <div class="hero-kicker">Dasbor Admin</div>
        <h1 class="admin-hero__title">Ruang kontrol untuk buku, pesanan, dan pengguna.</h1>
        <p class="hero-copy">Semua titik penting ada di satu tempat: lihat performa secara cepat, buka daftar buku tanpa mengetik URL, dan perbarui status pesanan dengan sekali klik.</p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="/admin/books">Buka Daftar Buku</a>
            <a class="btn btn-secondary" href="/admin/orders">Tinjau Pesanan</a>
        </div>
        <div class="meta-row" style="margin-top: 18px">
            <span class="badge badge--brand">Pusat Admin Aktif</span>
            <span class="badge">Aksi Cepat</span>
            <span class="badge badge--info">Ramah Seluler</span>
        </div>
    </div>

    <div class="admin-hero__side panel">
        <div class="admin-side__block">
            <div class="muted" style="font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.12em; font-weight: 800;">Focus today</div>
            <div class="admin-side__value">{{ $stats['pending_orders'] }}</div>
            <div class="muted">Orders waiting for confirmation</div>
        </div>
        <div class="admin-side__ring">
            <div class="admin-ring" style="--ring-value: {{ max(10, min(95, $stats['orders'] > 0 ? round(($stats['pending_orders'] / $stats['orders']) * 100) : 0)) }}%">
                <div class="admin-ring__value">{{ $stats['orders'] > 0 ? round(($stats['pending_orders'] / $stats['orders']) * 100) : 0 }}%</div>
                <div class="muted" style="font-size: 0.9rem">Rasio tertunda</div>
            </div>
        </div>
    </div>
</div>

<div class="admin-kpi-grid">
    <div class="stat-card stat-card--accent">
        <div class="muted">Total Pengguna</div>
        <div class="price">{{ $stats['users'] }}</div>
        <div class="badge badge--success">+ komunitas aktif</div>
    </div>
    <div class="stat-card">
        <div class="muted">Total Buku</div>
        <div class="price">{{ $stats['books'] }}</div>
        <div class="badge">Inventaris katalog</div>
    </div>
    <div class="stat-card">
        <div class="muted">Total Kontak</div>
        <div class="price">{{ $stats['contacts'] }}</div>
        <div class="badge badge--info">Pesan masuk</div>
    </div>
    <div class="stat-card">
        <div class="muted">Pesanan Tertunda</div>
        <div class="price">{{ $stats['pending_orders'] }}</div>
        <div class="badge badge--warning">Perlu tindakan</div>
    </div>
</div>

<div class="admin-grid">
    <div class="panel admin-chart">
        <div class="section-head">
            <div>
                <h2 class="section-title">Analitik Proyek</h2>
                <p class="section-lead">Pesanan mingguan disajikan sebagai visual ringkas.</p>
            </div>
            <span class="badge badge--brand">Orders pulse</span>
        </div>

        @php
            $chartBars = [24, 36, 64, 78, 52, 44, 58];
            $chartLabels = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
        @endphp
        <div class="admin-bar-chart">
            @foreach($chartBars as $index => $bar)
                <div class="admin-bar-chart__item">
                    <div class="admin-bar-chart__bar {{ $index === 3 ? 'is-primary' : '' }}" style="height: {{ $bar }}%"></div>
                    <div class="admin-bar-chart__label">{{ $chartLabels[$index] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="panel admin-reminder">
        <div class="hero-kicker">Pengingat</div>
        <h2 class="section-title" style="font-size: 1.75rem">Pertemuan dengan pemasok buku</h2>
        <p class="hero-copy" style="margin-bottom: 18px">Cek stok dan buku yang paling laku sebelum promo akhir pekan.</p>
        <div class="notice" style="margin-bottom: 16px">
            <strong>Waktu:</strong> 14:00 - 16:00
        </div>
        <a class="btn btn-primary" href="/admin/books">Mulai Tinjau</a>
    </div>

    <div class="panel admin-list">
        <div class="section-head">
            <div>
                <h2 class="section-title">Menu Cepat</h2>
                <p class="section-lead">Semua halaman inti admin.</p>
            </div>
        </div>
        <div class="timeline" style="margin-top: 0">
            <a class="timeline__item is-active" href="/admin/books"><span class="timeline__dot"></span><span>Kelola Buku</span></a>
            <a class="timeline__item is-active" href="/admin/categories"><span class="timeline__dot"></span><span>Kelola Kategori</span></a>
            <a class="timeline__item is-active" href="/admin/orders"><span class="timeline__dot"></span><span>Perbarui Pesanan</span></a>
            <a class="timeline__item is-active" href="/admin/users"><span class="timeline__dot"></span><span>Daftar Pengguna</span></a>
            <a class="timeline__item is-active" href="/admin/contacts"><span class="timeline__dot"></span><span>Kotak Masuk Kontak</span></a>
        </div>
    </div>

    <div class="panel admin-orders-panel">
        <div class="section-head">
            <div>
                <h2 class="section-title">Pesanan Terbaru</h2>
                <p class="section-lead">Pesanan terbaru yang siap ditindaklanjuti.</p>
            </div>
            <a class="btn btn-secondary" href="/admin/orders">Buka semua</a>
        </div>

        <div class="card-grid" style="gap: 12px">
            @forelse($recentOrders as $order)
                <div class="admin-order-row">
                    <div>
                        <div class="meta-row">
                            <strong>#{{ $order->id }}</strong>
                            <span class="badge status-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </div>
                        <div class="muted" style="margin-top: 6px">{{ $order->user?->name ?? 'Guest' }} • {{ $order->created_at->format('d M Y H:i') }}</div>
                        <div class="chip-row" style="margin-top: 10px">
                            <span class="badge badge--info">{{ strtoupper($order->payment_method) }}</span>
                            <span class="badge">{{ count($order->items) }} item</span>
                        </div>
                    </div>
                    <div class="price" style="margin: 0">Rp {{ number_format($order->total,0,',','.') }}</div>
                </div>
            @empty
                <div class="notice">Belum ada pesanan masuk.</div>
            @endforelse
        </div>
    </div>

    <div class="panel admin-orders-panel">
        <div class="section-head">
            <div>
                <h2 class="section-title">Kontak Terbaru</h2>
                <p class="section-lead">Pesan terbaru dari halaman kontak.</p>
            </div>
            <a class="btn btn-secondary" href="/admin/contacts">Buka inbox</a>
        </div>

        <div class="card-grid" style="gap: 12px">
            @forelse($recentContacts as $contact)
                <div class="admin-order-row">
                    <div>
                        <div class="meta-row">
                            <strong>{{ $contact->name }}</strong>
                            <span class="badge badge--brand">{{ $contact->email }}</span>
                        </div>
                        <div class="muted" style="margin-top: 6px">{{ $contact->created_at->format('d M Y H:i') }}</div>
                        <p style="margin: 10px 0 0">{{ \Illuminate\Support\Str::limit($contact->message, 140) }}</p>
                    </div>
                </div>
            @empty
                <div class="notice">Belum ada pesan kontak masuk.</div>
            @endforelse
        </div>
    </div>

@endsection
