@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Pesanan</p>
            <h1>Riwayat pembelian Anda</h1>
        </div>
    </section>

    <section class="section">
        @if ($orders->isEmpty())
            <div class="empty-state">
                <h3>Belum ada pesanan</h3>
                <p>Mulai berbelanja biji kopi favorit Anda sekarang juga.</p>
                <a href="{{ route('shop') }}" class="button button-primary">Belanja</a>
            </div>
        @else
            @foreach ($orders as $order)
                <div class="summary-box" style="margin-bottom: 20px;">
                    <div class="summary-row">
                        <span>Order #{{ $order->id }}</span>
                        <strong>{{ ucfirst($order->status) }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Pembayaran</span>
                        <strong>{{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}</strong>
                    </div>
                    <div class="summary-row">
                        <span>Tanggal</span>
                        <strong>{{ $order->created_at->format('d M Y') }}</strong>
                    </div>
                    @foreach ($order->items as $item)
                        <div class="summary-row">
                            <span>
                                {{ $item->product->name }}
                                — {{ $item->weight === '1kg' ? '1Kg' : '500g' }}
                                ×{{ $item->quantity }}
                                ({{ 'Rp ' . number_format($item->price, 0, ',', '.') }}/paket)
                            </span>
                            <strong>{{ 'Rp ' . number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                    <div class="summary-row">
                        <span>Total</span>
                        <strong>{{ 'Rp ' . number_format($order->total, 0, ',', '.') }}</strong>
                    </div>

                    @if ($order->payment_status !== 'paid')
                        <a href="{{ route('orders.payment', $order->id) }}" class="button button-primary">Lanjutkan Pembayaran</a>
                    @endif
                </div>
            @endforeach
        @endif
    </section>
@endsection
