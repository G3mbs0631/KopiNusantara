@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Keranjang</p>
            <h1>Daftar belanja Anda</h1>
        </div>
    </section>

    <section class="section cart-layout">
        @if (count($items) === 0)
            <div class="empty-state">
                <h3>Keranjang masih kosong</h3>
                <p>Tambahkan biji kopi favorit Anda untuk memulai pesanan.</p>
                <a href="{{ route('shop') }}" class="button button-primary">Belanja Sekarang</a>
            </div>
        @else
            <div class="cart-list">
                @foreach ($items as $row)
                    @php $product = $row['product']; @endphp
                    <div class="cart-item">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}">
                        <div class="cart-item-info">
                            <h3>{{ $product->name }}</h3>
                            <p>{{ $product->origin }} • {{ $product->roast_level }}</p>
                            <p><strong>Berat:</strong> {{ $row['weight'] === '1kg' ? '1 kilogram (1Kg)' : '500 gram (500g)' }}</p>
                            <p><strong>Harga satuan:</strong> {{ 'Rp ' . number_format($row['unit_price'], 0, ',', '.') }}</p>
                        </div>
                        <div class="cart-controls">
                            <form method="POST" action="{{ route('cart.update', $product->id) }}">
                                @csrf
                                <input type="hidden" name="weight" value="{{ $row['weight'] }}">
                                <input type="number" name="quantity" value="{{ $row['quantity'] }}" min="1">
                                <button type="submit" class="button button-secondary small">Update</button>
                            </form>
                            <form method="POST" action="{{ route('cart.remove', $product->id) }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="weight" value="{{ $row['weight'] }}">
                                <button type="submit" class="button button-danger small">Hapus</button>
                            </form>
                        </div>
                        <strong>{{ 'Rp ' . number_format($row['subtotal'], 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            </div>

            <aside class="summary-box">
                <h3>Ringkasan Belanja</h3>
                <div class="summary-row">
                    <span>Total</span>
                    <strong>{{ 'Rp ' . number_format($total, 0, ',', '.') }}</strong>
                </div>
                <a href="{{ route('checkout') }}" class="button button-primary wide">Checkout</a>
            </aside>
        @endif
    </section>
@endsection
