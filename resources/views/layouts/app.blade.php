<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kopi Nusantara')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="site-shell">
        <header class="topbar">
            <div class="brand-wrap">
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand-mark" aria-label="Logo biji kopi">
                        <svg viewBox="0 0 64 64" aria-hidden="true">
                            <path d="M24 16c-9 2-15 9-15 18 0 11 8 19 20 19 9 0 17-5 20-14 4-12-3-25-25-23zm-1 8c7-1 12 3 14 9-5-1-9 0-12 3-5 4-8 10-9 17-8-2-11-9-9-15 1-7 7-12 16-14zm25 10c-1 7-6 13-14 17 2-8 1-17-5-23 8-1 17 1 19 6z" fill="currentColor"/>
                            <path d="M25 24c-2 6 1 11 8 14" fill="none" stroke="#fff2df" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    Kopi Nusantara
                </a>
            </div>

            <nav class="main-nav">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('shop') }}">Toko</a>
                <a href="{{ route('cart.index') }}">Keranjang</a>
                @auth
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @else
                        <a href="{{ route('orders.index') }}">Pesanan</a>
                    @endif
                @endauth
            </nav>

            <div class="nav-actions">
                @guest
                    <a href="{{ route('login') }}" class="button button-secondary">Masuk</a>
                    <a href="{{ route('register') }}" class="button button-primary">Daftar</a>
                @else
                    <a href="{{ route('shop') }}#shop-search" class="search-icon-button" aria-label="Cari kopi">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M16 16L21 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </a>
                    <a href="{{ route('cart.index') }}" class="cart-icon-button" aria-label="Keranjang">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M3 4h2l2.2 9.2a1 1 0 0 0 .98.8h8.9a1 1 0 0 0 .97-.76L20 7H7" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="10" cy="17.5" r="1.5" fill="currentColor"/>
                            <circle cx="17" cy="17.5" r="1.5" fill="currentColor"/>
                        </svg>
                        @php $cartCount = collect(session('cart', []))->sum('quantity'); @endphp
                        <span class="cart-badge {{ $cartCount > 0 ? '' : 'cart-badge--hidden' }}">{{ $cartCount }}</span>
                    </a>
                    <span class="user-pill">Hi, {{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="button button-secondary">Keluar</button>
                    </form>
                @endguest
            </div>
        </header>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
