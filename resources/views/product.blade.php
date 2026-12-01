@extends('layouts.app')

@section('title', $product->name . ' | Kopi Nusantara')

@section('content')
    <section class="product-detail">
        <div class="product-image-box">
            <img src="{{ $product->image }}" alt="{{ $product->name }}">
        </div>

        <div class="product-detail-copy">
            <p class="eyebrow">{{ $product->origin }}</p>
            <h1>{{ $product->name }}</h1>
            <div class="price-block">
                <strong>{{ $product->price_rupiah }}</strong>
                <span>{{ $product->roast_level }}</span>
            </div>
            <p>{{ $product->description }}</p>

            <div class="detail-specs">
                <div>
                    <span>Asal</span>
                    <strong>{{ $product->origin }}</strong>
                </div>
                <div>
                    <span>Roast</span>
                    <strong>{{ $product->roast_level }}</strong>
                </div>
                <div>
                    <span>Stok</span>
                    <strong>{{ $product->stock }} pcs</strong>
                </div>
            </div>

            <form method="POST" action="{{ route('cart.add', $product->id) }}" class="buy-form">
                @csrf
                <label for="weight">Pilihan berat</label>
                <select id="weight" name="weight" required>
                    <option value="500g" data-price="{{ $product->priceForWeight('500g') }}">500 gram</option>
                    <option value="1kg" data-price="{{ $product->priceForWeight('1kg') }}">1 kilogram</option>
                </select>

                <strong id="selected-weight-price" style="margin: 8px 0; display: block;">
                    {{ $product->rupiahForWeight('500g') }}
                </strong>

                <label for="quantity">Jumlah</label>
                <input type="number" id="quantity" name="quantity" min="1" max="{{ $product->stock }}" value="1">
                <button type="submit" class="button button-primary">Tambah ke Keranjang</button>
            </form>

            <script>
                const weightSelect = document.getElementById('weight');
                const selectedWeightPrice = document.getElementById('selected-weight-price');

                weightSelect.addEventListener('change', function () {
                    const price = Number(this.options[this.selectedIndex].dataset.price);
                    selectedWeightPrice.textContent = 'Rp ' + price.toLocaleString('id-ID');
                });
            </script>
        </div>
    </section>
@endsection
