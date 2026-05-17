@extends('layouts.app')

@section('title', 'Admin Contacts')

@section('content')
@php($totalContacts = $contacts->total())

<div class="section-head">
    <div>
        <div class="hero-kicker">Contact inbox</div>
        <h1 class="section-title">Pesan dari halaman contact.</h1>
        <p class="section-lead">Semua pesan yang user kirim via form contact muncul di sini.</p>
    </div>
    <div class="hero-actions">
        <div class="badge badge--brand">{{ $totalContacts }} pesan</div>
        <a class="btn btn-secondary" href="/admin">Kembali ke dashboard</a>
    </div>
</div>

<div class="panel">
    <div class="section-head">
        <div>
            <h2 class="section-title" style="font-size: 1.6rem">Inbox</h2>
            <p class="section-lead">Cari pesan berdasarkan nama, email, atau isi pesan.</p>
        </div>
        <form method="GET" action="/admin/contacts" style="display:flex; gap:10px; align-items:center">
            <input name="q" type="search" placeholder="Cari pesan..." value="{{ request('q') }}" style="min-width:220px;">
            <button class="btn btn-secondary" type="submit">Cari</button>
            <a class="btn" href="/admin/contacts">Reset</a>
        </form>
    </div>

    @if($contacts->isEmpty())
        <div class="notice">Belum ada pesan contact.</div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($contacts as $contact)
                        <tr>
                            <td>{{ $contact->id }}</td>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->message }}</td>
                            <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <form method="POST" action="/admin/contacts/{{ $contact->id }}" onsubmit="return confirm('Hapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div style="margin-top: 18px">{{ $contacts->appends(request()->query())->links() }}</div>
</div>
@endsection
