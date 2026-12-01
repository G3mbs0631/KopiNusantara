@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Checkout</p>
            <h1>Konfirmasi pesanan Anda</h1>
        </div>
    </section>

    <section class="section cart-layout">
        <div class="cart-list">
            @foreach ($items as $item)
                <div class="cart-item">
                    <img src="{{ $item['product']->image }}" alt="{{ $item['product']->name }}">
                    <div class="cart-item-info">
                        <h3>{{ $item['product']->name }}</h3>
                        <p>Berat: {{ $item['weight'] === '1kg' ? '1 kilogram (1Kg)' : '500 gram (500g)' }}</p>
                        <p>{{ $item['quantity'] }} pcs • {{ 'Rp ' . number_format($item['unit_price'], 0, ',', '.') }} per paket</p>
                    </div>
                    <div></div>
                    <strong>{{ 'Rp ' . number_format($item['subtotal'], 0, ',', '.') }}</strong>
                </div>
            @endforeach
        </div>

        <aside class="summary-box">
            <h3>Ringkasan</h3>
            <div class="summary-row">
                <span>Subtotal</span>
                <strong>{{ 'Rp ' . number_format($total, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-row">
                <span>Pengiriman</span>
                <strong>Gratis</strong>
            </div>
            <div class="summary-row">
                <span>Total</span>
                <strong>{{ 'Rp ' . number_format($total, 0, ',', '.') }}</strong>
            </div>

            <form method="POST" action="{{ route('orders.store') }}" style="margin-top: 18px;">
                @csrf

                <div class="form-group">
                    <label for="shipping_address">Alamat pengiriman</label>
                    <textarea id="shipping_address" name="shipping_address" rows="4" required>{{ old('shipping_address') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="payment_method">Pilih metode pembayaran</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">-- Pilih --</option>
                        <option value="bank_transfer">Transfer Bank</option>
                        <option value="e_wallet">E-Wallet</option>
                        <option value="credit_card">Kartu Kredit</option>
                        <option value="cod">Cash on Delivery</option>
                    </select>
                </div>

                <button type="submit" class="button button-primary wide">Konfirmasi Pesanan</button>
            </form>
        </aside>
    </section>
@endsection
