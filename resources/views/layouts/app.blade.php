<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Web Book')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php($isAdminArea = request()->is('admin*'))
@php($isAuthenticatedAdmin = auth()->check() && auth()->user()->is_admin)

@if($isAdminArea && $isAuthenticatedAdmin)
<div class="admin-layout">
    <aside class="admin-sidebar">
        <a class="brand admin-brand" href="/admin">
            <span class="brand__copy">
                Admin Hub
                <small>Book commerce control room</small>
            </span>
        </a>

        <div class="admin-sidebar__section">
            <div class="admin-sidebar__label">Main</div>
            <a class="admin-menu__item {{ request()->is('admin') ? 'is-active' : '' }}" href="/admin">Dashboard</a>
            <a class="admin-menu__item {{ request()->is('admin/books*') ? 'is-active' : '' }}" href="/admin/books">Books</a>
            <a class="admin-menu__item {{ request()->is('admin/orders*') ? 'is-active' : '' }}" href="/admin/orders">Orders</a>
            <a class="admin-menu__item {{ request()->is('admin/categories*') ? 'is-active' : '' }}" href="/admin/categories">Categories</a>
            <a class="admin-menu__item {{ request()->is('admin/users*') ? 'is-active' : '' }}" href="/admin/users">Users</a>
            <a class="admin-menu__item {{ request()->is('admin/contacts*') ? 'is-active' : '' }}" href="/admin/contacts">Contacts</a>
        </div>

        <div class="admin-sidebar__section">
            <div class="admin-sidebar__label">General</div>
            <a class="admin-menu__item" href="/">Go to site</a>
            <a class="admin-menu__item" href="/books">Public books</a>
            <a class="admin-menu__item" href="/cart">Cart</a>
        </div>

        

        <form method="POST" action="/logout" style="margin-top: auto">
            @csrf
            <button class="btn btn-secondary" type="submit" style="width: 100%">Logout</button>
        </form>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="admin-search">
                <span>⌕</span>
                <input type="text" value="" placeholder="Search admin data" aria-label="Search admin data" disabled>
            </div>

            <div class="admin-topbar__actions">
                <a class="btn btn-secondary" href="/admin/books">Books</a>
                <a class="btn btn-primary" href="/admin/orders">Orders</a>
                <a class="btn btn-secondary" href="/admin/contacts">Contacts</a>
                <div class="admin-userchip">
                    <div class="admin-userchip__avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <div>
                        <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                        <div class="muted" style="font-size: 0.82rem">Administrator</div>
                    </div>
                </div>
            </div>
        </header>

        <main class="site-main admin-content">
            @if(session('success'))
                <div class="notice notice--success" style="margin-bottom: 18px">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="notice" style="margin-bottom: 18px">{{ session('info') }}</div>
            @endif
            @if(session('error'))
                <div class="notice notice--error" style="margin-bottom: 18px">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="notice notice--error" style="margin-bottom: 18px">{{ $errors->first() }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
@else
<div class="site-shell">
    <header class="site-header">
        <div class="site-header__inner">
            <a class="brand" href="/">
                
                <span class="brand__copy">
                    Web Book
                    <small>Pilihan Kita Semua</small>
                </span>
            </a>
            <nav class="site-nav">
                <a class="nav-link {{ request()->is('/') ? 'nav-link--active' : '' }}" href="/">Home</a>
                <a class="nav-link {{ request()->is('books*') ? 'nav-link--active' : '' }}" href="/books">Books</a>
                <a class="nav-link {{ request()->is('about') ? 'nav-link--active' : '' }}" href="/about">About</a>
                <a class="nav-link {{ request()->is('contact') ? 'nav-link--active' : '' }}" href="/contact">Contact</a>
                <a class="nav-link {{ request()->is('cart') ? 'nav-link--active' : '' }}" href="/cart">Cart</a>
                @auth
                    @if(auth()->user()->is_admin)
                        <a class="nav-link {{ request()->is('admin*') ? 'nav-link--active' : '' }}" href="/admin">Admin</a>
                    @else
                        <a class="nav-link {{ request()->is('orders') ? 'nav-link--active' : '' }}" href="/orders">Pesanan Saya</a>
                    @endif
                    <form method="POST" action="/logout">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Logout</button>
                    </form>
                @else
                    <a class="btn btn-secondary" href="/login">Login</a>
                    <a class="btn btn-primary" href="/register">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="site-main">
        @if(session('success'))
            <div class="notice notice--success" style="margin-bottom: 18px">{{ session('success') }}</div>
        @endif
        @if(session('info'))
            <div class="notice" style="margin-bottom: 18px">{{ session('info') }}</div>
        @endif
        @if(session('error'))
            <div class="notice notice--error" style="margin-bottom: 18px">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="notice notice--error" style="margin-bottom: 18px">{{ $errors->first() }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="site-footer__inner">
            <div class="panel" style="padding: 18px 22px">
                <strong>Web Book {{ date('Y') }}</strong>
            </div>
        </div>
    </footer>
</div>
@endif
</body>
</html>
