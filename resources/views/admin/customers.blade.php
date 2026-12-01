@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
    <div class="admin-page-header">
        <div><p class="admin-eyebrow">Database Pelanggan</p><h1>Data Pelanggan</h1></div>
    </div>

    <div class="admin-table-card">
        <div class="admin-table-card-header"><h2>{{ $customers->count() }} Pelanggan Terdaftar</h2></div>
        <div class="admin-table-scroll">
            <table class="admin-table">
                <thead><tr><th>Pelanggan</th><th>Email</th><th>Jumlah Pesanan</th><th>Bergabung</th></tr></thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td><strong>{{ $customer->name }}</strong></td>
                            <td>{{ $customer->email }}</td>
                            <td>{{ $customer->orders_count }}</td>
                            <td>{{ $customer->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-empty">Belum ada pelanggan terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
