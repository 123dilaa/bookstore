@extends('layouts.app')

@section('content')
<div class="split--orders">
    <div class="hero-card">
        <div class="hero-kicker">Contact</div>
        <h1 class="hero-title" style="max-width: 10ch">Ping admin kalau ada hal yang perlu dibantu.</h1>
        <p class="hero-copy">Form ini tetap simple, tapi tampilannya lebih rapi dan cocok buat user yang pengin cepat kirim pesan.</p>
    </div>
    <div class="panel">
        <form method="POST" action="/contact" class="form-grid">
            @csrf
            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" placeholder="Nama kamu">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="name@email.com">
            </div>
            <div class="field">
                <label for="message">Pesan</label>
                <textarea id="message" name="message" placeholder="Tulis pesan kamu"></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Kirim</button>
        </form>
    </div>
</div>
@endsection
