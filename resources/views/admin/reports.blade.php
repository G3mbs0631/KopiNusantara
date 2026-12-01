@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
    <div class="admin-page-header">
        <div><p class="admin-eyebrow">Analisis Transaksi</p><h1>Laporan Penjualan</h1></div>
    </div>

    <form method="GET" action="{{ route('admin.reports') }}" class="admin-filter-card">
        <div class="admin-form-group"><label for="start_date">Tanggal mulai</label><input id="start_date" type="date" name="start_date" value="{{ $startDate }}"></div>
        <div class="admin-form-group"><label for="end_date">Tanggal akhir</label><input id="end_date" type="date" name="end_date" value="{{ $endDate }}"></div>
        <button type="submit" class="admin-primary-button">Filter</button>
    </form>

    <div class="admin-stat-grid admin-stat-grid-one">
        <div class="admin-stat-card"><span>Total Penjualan Berhasil</span><strong>{{ 'Rp ' . number_format($totalSales, 0, ',', '.') }}</strong></div>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Pesanan</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td><span class="admin-status status-success">{{ ucfirst($order->status) }}</span></td>
                            <td><strong>{{ 'Rp ' . number_format($order->total, 0, ',', '.') }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="admin-empty">Tidak ada transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
