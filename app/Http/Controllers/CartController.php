<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session()->get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $cartKey => $item) {
            $product = Product::find($item['product_id'] ?? $cartKey);

            if (! $product) {
                continue;
            }

            $savedWeight = $item['weight'] ?? '500g';
            $weight = in_array($savedWeight, ['500g', '1kg'], true)
                ? $savedWeight
                : '500g';
            $unitPrice = $product->priceForWeight($weight);
            $itemTotal = $unitPrice * $item['quantity'];
            $total += $itemTotal;

            $items[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'weight' => $weight,
                'unit_price' => $unitPrice,
                'subtotal' => $itemTotal,
                'cart_key' => $cartKey,
            ];
        }

        return view('cart', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);
        $quantity = max(1, (int) $request->input('quantity', 1));
        $weight = $request->input('weight', '500g');
        $weight = in_array($weight, ['500g', '1kg'], true) ? $weight : '500g';
        $cartKey = $product->id . ':' . $weight;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'weight' => $weight,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', $product->name . ' berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);
        $quantity = max(1, (int) $request->input('quantity', 1));
        $weight = $request->input('weight', '500g');
        $cartKey = $product->id . ':' . $weight;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);
        $weight = request()->input('weight', '500g');
        $cartKey = $product->id . ':' . $weight;

        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', $product->name . ' dihapus dari keranjang.');
    }

    public function checkout(): View|RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')->with('error', 'Keranjang Anda masih kosong.');
        }

        $items = [];
        $total = 0;

        foreach ($cart as $cartKey => $item) {
            $product = Product::find($item['product_id'] ?? $cartKey);

            if (! $product) {
                continue;
            }

            $savedWeight = $item['weight'] ?? '500g';
            $weight = in_array($savedWeight, ['500g', '1kg'], true)
                ? $savedWeight
                : '500g';
            $unitPrice = $product->priceForWeight($weight);
            $subtotal = $unitPrice * $item['quantity'];
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'weight' => $weight,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];
        }

        return view('checkout', [
            'items' => $items,
            'total' => $total,
        ]);
    }
}
