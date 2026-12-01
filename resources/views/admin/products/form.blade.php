@extends('layouts.admin')

@section('title', $mode === 'create' ? 'Tambah Produk' : 'Edit Produk')

@section('content')
    <section class="auth-panel">
        <h1>{{ $mode === 'create' ? 'Tambah produk baru' : 'Edit produk' }}</h1>

        @if ($errors->any())
            <div class="alert alert-error">
                <strong>Produk belum dapat disimpan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $mode === 'create' ? route('admin.products.store') : route('admin.products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Nama produk</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="origin">Asal kopi</label>
                    <input id="origin" type="text" name="origin" value="{{ old('origin', $product->origin) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="price_500g">Harga 500g</label>
                    <input id="price_500g" type="number" name="price_500g" min="1" value="{{ old('price_500g', $product->price_500g ?? $product->price) }}" required>
                </div>
                <div class="form-group">
                    <label for="price_1kg">Harga 1Kg</label>
                    <input id="price_1kg" type="number" name="price_1kg" min="1" value="{{ old('price_1kg', $product->price_1kg) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="stock">Stok</label>
                    <input id="stock" type="number" name="stock" value="{{ old('stock', $product->stock) }}" required>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="roast_level">Tingkat sangrai</label>
                    <input id="roast_level" type="text" name="roast_level" value="{{ old('roast_level', $product->roast_level) }}" required>
                </div>
                <div class="form-group">
                    <label for="image">Foto produk</label>
                    <input id="image" type="file" name="image" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label for="image_url">Atau masukkan URL gambar</label>
                <input id="image_url" type="url" name="image_url" value="{{ old('image_url', filter_var($product->image, FILTER_VALIDATE_URL) ? $product->image : '') }}" placeholder="https://...">
            </div>

            @if ($product->image)
                <div class="form-group">
                    <label>Preview gambar saat ini</label>
                    <img src="{{ $product->image }}" alt="Preview {{ $product->name }}" style="max-width:220px; border-radius: 12px; margin-top: 8px; border: 1px solid #e4d7c5;">
                </div>
            @endif

            <label class="checkbox-row">
                <input type="checkbox" name="featured" value="1" {{ old('featured', $product->featured) ? 'checked' : '' }}>
                <span>Jadikan produk unggulan</span>
            </label>

            <div class="form-actions">
                <button type="submit" class="button button-primary">{{ $mode === 'create' ? 'Simpan Produk' : 'Update Produk' }}</button>
                <a href="{{ route('admin.products.index') }}" class="button button-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection
