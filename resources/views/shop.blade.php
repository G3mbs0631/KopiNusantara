@extends('layouts.app')

@section('title', 'Toko Kopi Nusantara')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Katalog Produk</p>
            <h1>Semua biji kopi pilihan kami</h1>
        </div>
    </section>

    <section class="section">
        <div class="shop-toolbar">
            <form method="GET" action="{{ route('shop') }}" class="shop-search-form">
                <label class="shop-search" for="shop-search">
                    <span class="shop-search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M16 16L21 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input id="shop-search" type="search" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Cari kopi yang Anda inginkan" aria-label="Cari kopi">
                </label>
                <button type="submit" class="button button-primary small">Cari</button>
            </form>
        </div>

        <div class="product-grid">
            @forelse ($products as $product)
                <article class="product-card">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}">
                    <div class="product-body">
                        <p class="meta">{{ $product->origin }} · {{ $product->roast_level }}</p>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                        <div class="price-row">
                            <strong>{{ $product->price_rupiah }}</strong>
                            <span class="stock">Stok: {{ $product->stock }}</span>
                        </div>
                        <div class="card-actions">
                            <a href="{{ route('product.show', $product->slug) }}" class="button button-secondary small">Detail</a>
                            <form method="POST" action="{{ route('cart.add', $product->id) }}">
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="button button-primary small">+ Keranjang</button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada produk yang sesuai pencarian.</p>
            @endforelse
        </div>
    </section>
@endsection
