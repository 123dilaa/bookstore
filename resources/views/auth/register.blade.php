@extends('layouts.app')

@section('content')
<div class="split--orders">
    <div class="hero-card">
        <div class="hero-kicker">New account</div>
        <h1 class="hero-title" style="max-width: 9ch">Register dan mulai beli.</h1>
        <p class="hero-copy">Bikin akun supaya semua pesanan kamu punya histori, status jelas, dan checkout berikutnya tinggal gas.</p>
        <div class="meta-row">
            <span class="badge badge--brand">Order history</span>
            <span class="badge">Quick checkout</span>
            <span class="badge badge--success">Gen Z friendly</span>
        </div>
    </div>

    <div class="panel">
        <h2>Register</h2>
        <form method="POST" action="/register" class="form-grid" style="margin-top: 18px">
            @csrf
            <input type="hidden" name="redirect" value="{{ request('redirect', '/') }}">
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" placeholder="Nama kamu">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="name@email.com">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Minimal 6 karakter">
            </div>
            <button class="btn btn-primary" type="submit">Register</button>
        </form>
        <div class="notice" style="margin-top: 16px">
            Sudah punya akun? <a href="/login?redirect={{ urlencode(request('redirect', '/')) }}" style="color: var(--brand-strong); font-weight: 800">Login</a>
        </div>
    </div>
</div>
@endsection
