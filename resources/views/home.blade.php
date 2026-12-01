@extends('layouts.app')

@section('title', 'Kopi Nusantara | Bijian Kopi Terbaik')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">Biji kopi pilihan dari petani Indonesia</p>
            <h1>Rasakan aroma asli nusantara dalam setiap tegukan.</h1>
            <p class="hero-text">
                Kopi Nusantara menghadirkan biji kopi berkualitas unggul untuk kebutuhan harian, espresso, hingga sajian artisanal Anda.
            </p>
            <div class="hero-actions">
                <a href="{{ route('shop') }}" class="button button-primary">Belanja Sekarang</a>
                <a href="{{ route('home') }}#best-seller" class="button button-secondary">Lihat Bestseller</a>
                <a href="{{ route('shop') }}#shop-search" class="search-icon-button" aria-label="Cari kopi">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="5.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M16 16L21 21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </a>
            </div>
            <ul class="hero-stats">
                <li><strong>25k+</strong><span>Pelanggan puas</span></li>
                <li><strong>100%</strong><span>Original beans</span></li>
                <li><strong>48 jam</strong><span>Pengiriman cepat</span></li>
            </ul>
        </div>

        <div class="hero-visual">
            <div class="coffee-bag">
                <div class="bag-top"></div>
                <div class="bag-label">Kopi Nusantara</div>
            </div>
        </div>
    </section>

    <section class="section" id="best-seller">
        <div class="section-heading">
            <div>
                <p class="eyebrow">Best Seller</p>
                <h2>Produk favorit pelanggan</h2>
            </div>
            <a href="{{ route('shop') }}" class="button button-secondary">Lihat semua</a>
        </div>

        <div class="product-grid">
            @foreach ($featuredProducts as $product)
                <article class="product-card">
                    <img src="{{ $product->image }}" alt="{{ $product->name }}">
                    <div class="product-body">
                        <p class="meta">{{ $product->origin }} · {{ $product->roast_level }}</p>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($product->description, 90) }}</p>
                        <div class="price-row">
                            <strong>{{ $product->price_rupiah }}</strong>
                            <a href="{{ route('product.show', $product->slug) }}" class="button button-primary small">Detail</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section benefits">
        <div class="section-heading center">
            <p class="eyebrow">Kenapa pilih kami</p>
            <h2>Komitmen kualitas biji kopi terbaik</h2>
        </div>

        <div class="benefit-grid">
            <div class="benefit-card">
                <span>🌱</span>
                <h3>Petani lokal</h3>
                <p>Mendukung usaha tani lokal dan proses panen yang bertanggung jawab.</p>
            </div>
            <div class="benefit-card">
                <span>🔥</span>
                <h3>Roasting presisi</h3>
                <p>Proses sangrai yang tepat menjaga cita rasa, aroma, dan keseimbangan kopi.</p>
            </div>
            <div class="benefit-card">
                <span>🚚</span>
                <h3>Pengiriman cepat</h3>
                <p>Produk kami sampai tepat waktu dengan kemasan yang aman dan higienis.</p>
            </div>
        </div>
    </section>
@endsection
