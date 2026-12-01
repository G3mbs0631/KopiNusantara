@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->id)

@section('content')
    <div class="admin-page-header">
        <div><p class="admin-eyebrow">Pesanan #{{ $order->id }}</p><h1>Detail Pesanan</h1></div>
        <a href="{{ route('admin.orders.index') }}" class="admin-secondary-button">Kembali</a>
    </div>

    <div class="admin-detail-grid">
        <div class="admin-table-card">
            <div class="admin-table-card-header"><h2>Produk Dipesan</h2></div>
            <div class="admin-table-scroll">
                <table class="admin-table">
                    <thead><tr><th>Produk</th><th>Berat</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td><strong>{{ $item->product->name }}</strong></td>
                                <td>{{ $item->weight === '1kg' ? '1 kilogram (1Kg)' : '500 gram (500g)' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ 'Rp ' . number_format($item->price, 0, ',', '.') }}</td>
                                <td><strong>{{ 'Rp ' . number_format($item->price * $item->quantity, 0, ',', '.') }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <aside class="admin-form-card">
            <h2>Informasi Pesanan</h2>
            <dl class="admin-details">
                <div><dt>Pelanggan</dt><dd>{{ $order->user->name }}</dd></div>
                <div><dt>Email</dt><dd>{{ $order->user->email }}</dd></div>
                <div><dt>Alamat</dt><dd>{{ $order->shipping_address }}</dd></div>
                <div><dt>Metode</dt><dd>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</dd></div>
                <div><dt>Total</dt><dd><strong>{{ 'Rp ' . number_format($order->total, 0, ',', '.') }}</strong></dd></div>
            </dl>

            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                @csrf
                @method('PUT')
                <label for="order-status">Status pesanan</label>
                <select id="order-status" name="status">
                    @foreach (['pending', 'processing', 'shipped', 'paid', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="admin-primary-button wide">Simpan Status</button>
            </form>
        </aside>
    </div>
@endsection
