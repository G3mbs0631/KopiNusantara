@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
    <section class="page-header">
        <div>
            <p class="eyebrow">Admin</p>
            <h1>Manajemen produk kopi</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="button button-primary">Tambah Produk</a>
    </section>

    <section class="section">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Asal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->price_rupiah }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>{{ $product->origin }}</td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="button button-secondary small">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button-danger small">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
