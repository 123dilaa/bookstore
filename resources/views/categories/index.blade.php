@extends('layouts.app')

@section('content')
<h2>Kategori</h2>
<form method="POST" action="/admin/categories">@csrf
    <input name="name" placeholder="Nama kategori">
    <button>Tambah</button>
</form>
<ul>
@foreach($categories as $cat)
    <li>{{ $cat->name }}
        <form method="POST" action="/admin/categories/{{ $cat->id }}">@csrf @method('DELETE')<button>Hapus</button></form>
    </li>
@endforeach
</ul>
@endsection
