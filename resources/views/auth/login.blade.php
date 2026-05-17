@extends('layouts.app')

@section('content')
<div class="split--orders">
    <div class="hero-card">
        <div class="hero-kicker">Welcome back</div>
        <h1 class="hero-title" style="max-width: 9ch">Login dulu, lanjut checkout.</h1>
        <p class="hero-copy">Masuk supaya order kamu tersimpan, status pesanan bisa dipantau, dan transaksi berikutnya terasa lebih cepat.</p>
        <div class="meta-row">
            <span class="badge badge--brand">Pesanan tersimpan</span>
            <span class="badge">Tracking status</span>
            <span class="badge badge--info">QRIS / TF / Tunai</span>
        </div>
    </div>

    <div class="panel">
        <h2>Login</h2>
        <form method="POST" action="/login" class="form-grid" style="margin-top: 18px">
            @csrf
            <input type="hidden" name="redirect" value="{{ request('redirect', '/') }}">
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="name@email.com">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="••••••••">
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>
        <div class="notice" style="margin-top: 16px">
            Belum punya akun? <a href="/register?redirect={{ urlencode(request('redirect', '/')) }}" style="color: var(--brand-strong); font-weight: 800">Register</a>
        </div>
    </div>
</div>
@endsection
