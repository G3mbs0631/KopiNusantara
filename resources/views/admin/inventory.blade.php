@extends('layouts.admin')

@section('title', 'Inventaris / Stok')

@section('content')
    <div class="admin-page-header">
        <div>
            <p class="admin-eyebrow">Stok Produk</p>
            <h1>Inventaris Kopi</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="admin-primary-button">Tambah Produk</a>
    </div>

    <div class="admin-stat-grid admin-stat-grid-three">
        <div class="admin-stat-card"><span>Stok Tersedia</span><strong>{{ $availableStock }}</strong></div>
        <div class="admin-stat-card warning"><span>Stok Menipis</span><strong>{{ $lowStock }}</strong></div>
        <div class="admin-stat-card danger"><span>Stok Habis</span><strong>{{ $outOfStock }}</strong></div>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-card-header"><h2>Daftar Stok</h2></div>
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Produk</th><th>Stok</th><th>Status</th><th>Harga 500g</th><th>Harga 1Kg</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong><small>{{ $product->origin }}</small></td>
                            <td><strong>{{ $product->stock }}</strong> pcs</td>
                            <td>
                                @if ($product->stock === 0)
                                    <span class="admin-status status-danger">Habis</span>
                                @elseif ($product->stock <= 5)
                                    <span class="admin-status status-warning">Menipis</span>
                                @else
                                    <span class="admin-status status-success">Tersedia</span>
                                @endif
                            </td>
                            <td>{{ 'Rp ' . number_format($product->price_500g ?? $product->price, 0, ',', '.') }}</td>
                            <td>{{ 'Rp ' . number_format($product->price_1kg ?? $product->price, 0, ',', '.') }}</td>
                            <td><a href="{{ route('admin.products.edit', $product->id) }}" class="admin-link-button">Atur Stok</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="admin-empty">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
