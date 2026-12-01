@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="admin-page-header">
        <div>
            <p class="admin-eyebrow">Ringkasan Bisnis</p>
            <h1>Dashboard Kopi Nusantara</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="admin-primary-button">Tambah Produk</a>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat-card">
            <span>Total Penjualan</span>
            <strong>{{ 'Rp ' . number_format($totalRevenue, 0, ',', '.') }}</strong>
            <form action="{{ route('admin.total-sales.update') }}" method="POST" class="admin-sales-form">
                @csrf
                <label for="total_sales">Edit total penjualan</label>
                <div>
                    <input id="total_sales" type="number" name="total_sales" min="0" step="1000" value="{{ $totalRevenue }}">
                    <button type="submit" class="admin-primary-button">Simpan</button>
                </div>
            </form>
        </div>
        <div class="admin-stat-card"><span>Jumlah Produk</span><strong>{{ $totalProducts }}</strong></div>
        <div class="admin-stat-card"><span>Pesanan Pending</span><strong>{{ $pendingOrders }}</strong></div>
        <div class="admin-stat-card"><span>Jumlah Pelanggan</span><strong>{{ $totalCustomers }}</strong></div>
    </div>

    <div class="admin-chart-card">
        <div class="admin-chart-heading">
            <div><p class="admin-eyebrow">Performa</p><h2>Ringkasan Penjualan</h2></div>
            <a href="{{ route('admin.reports') }}" class="admin-link-button">Lihat Laporan</a>
        </div>
        <div class="admin-chart-bars" aria-label="Ringkasan penjualan">
            @for ($i = 1; $i <= 7; $i++)
                @php $height = 35 + (($i * 17 + $totalRevenue) % 55); @endphp
                <div class="admin-chart-bar"><span style="height: {{ $height }}%"></span><small>Hari {{ $i }}</small></div>
            @endfor
        </div>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-card-header">
            <div><p class="admin-eyebrow">Aktivitas Terbaru</p><h2>Pesanan Terakhir</h2></div>
            <a href="{{ route('admin.orders.index') }}" class="admin-link-button">Kelola Pesanan</a>
        </div>
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ 'Rp ' . number_format($order->total, 0, ',', '.') }}</td>
                            <td><span class="admin-status status-{{ in_array($order->status, ['paid', 'completed']) ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($order->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-empty">Belum ada pesanan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
