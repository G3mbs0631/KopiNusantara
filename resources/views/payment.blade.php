@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Pembayaran</p>
            <h1>Proses pembayaran pesanan</h1>
        </div>
    </section>

    <section class="section cart-layout">
        <div class="summary-box">
            <h3>Detail transaksi</h3>
            <div class="summary-row">
                <span>Nomor Order</span>
                <strong>#{{ $order->id }}</strong>
            </div>
            <div class="summary-row">
                <span>Metode</span>
                <strong>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</strong>
            </div>
            <div class="summary-row">
                <span>Total</span>
                <strong>{{ 'Rp ' . number_format($order->total, 0, ',', '.') }}</strong>
            </div>
            <div class="summary-row">
                <span>Status</span>
                <strong>{{ ucfirst($order->payment_status) }}</strong>
            </div>
            <div class="summary-row">
                <span>Referensi</span>
                <strong>{{ $payment->reference ?? 'Belum tersedia' }}</strong>
            </div>
        </div>

        <div class="summary-box">
            <h3>Instruksi pembayaran</h3>
            @if ($order->payment_method === 'bank_transfer')
                <p>Transfer ke rekening <strong>Bank BCA 1234567890</strong> a.n. Kopi Nusantara.</p>
            @elseif ($order->payment_method === 'e_wallet')
                <p>Scan QRIS atau kirim ke nomor e-wallet <strong>0812-3456-7890</strong>.</p>
            @elseif ($order->payment_method === 'credit_card')
                <p>Masukkan detail kartu kredit Anda dan ikuti instruksi berikutnya.</p>
            @else
                <p>Pembayaran COD akan dibayarkan saat pesanan tiba di alamat Anda.</p>
            @endif

            <form method="POST" action="{{ route('orders.pay', $order->id) }}">
                @csrf
                <button type="submit" class="button button-primary wide">Bayar Sekarang</button>
            </form>
        </div>
    </section>
@endsection
