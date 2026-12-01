@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
    <div class="admin-page-header">
        <div><p class="admin-eyebrow">Transaksi Pelanggan</p><h1>Kelola Pesanan</h1></div>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>{{ $order->user->name }}<small>{{ $order->user->email }}</small></td>
                            <td>{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td><strong>{{ 'Rp ' . number_format($order->total, 0, ',', '.') }}</strong></td>
                            <td><span class="admin-status status-{{ in_array($order->status, ['paid', 'completed']) ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst($order->status) }}</span></td>
                            <td><a href="{{ route('admin.orders.show', $order->id) }}" class="admin-link-button">Lihat Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="admin-empty">Belum ada pesanan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
