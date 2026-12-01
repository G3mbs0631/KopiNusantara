<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['items.product', 'payments'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders', [
            'orders' => $orders,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('shop')->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'shipping_address' => ['required', 'string', 'min:10'],
            'payment_method' => ['required', 'in:bank_transfer,e_wallet,credit_card,cod'],
        ]);

        $total = 0;
        $items = [];

        foreach ($cart as $cartKey => $item) {
            $product = Product::findOrFail($item['product_id'] ?? $cartKey);
            $savedWeight = $item['weight'] ?? '500g';
            $weight = in_array($savedWeight, ['500g', '1kg'], true)
                ? $savedWeight
                : '500g';

            if ($product->stock < $item['quantity']) {
                return back()->with('error', 'Stok ' . $product->name . ' tidak mencukupi.');
            }

            $unitPrice = $product->priceForWeight($weight);
            $subtotal = $unitPrice * $item['quantity'];
            $total += $subtotal;
            $items[] = [
                'product' => $product,
                'quantity' => $item['quantity'],
                'weight' => $weight,
                'price' => $unitPrice,
            ];
        }

        $order = Order::create([
            'user_id' => Auth::id(),
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $data['payment_method'],
            'payment_status' => 'pending',
            'shipping_address' => $data['shipping_address'],
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'quantity' => $item['quantity'],
                'weight' => $item['weight'],
                'price' => $item['price'],
            ]);

            $item['product']->decrement('stock', $item['quantity']);
        }

        Payment::create([
            'order_id' => $order->id,
            'method' => $data['payment_method'],
            'status' => 'pending',
            'amount' => $total,
            'reference' => 'PAY-' . strtoupper(Str::random(8)),
        ]);

        session()->forget('cart');

        return redirect()->route('orders.payment', $order->id)->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function paymentPage(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $payment = $order->payments()->latest()->first();

        return view('payment', [
            'order' => $order,
            'payment' => $payment,
        ]);
    }

    public function pay(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $payment = $order->payments()->latest()->first();

        if (! $payment) {
            return redirect()->route('orders.index')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $payment->update([
            'status' => 'paid',
            'reference' => $payment->reference ?? 'PAY-' . strtoupper(Str::random(8)),
        ]);

        $order->update([
            'payment_status' => 'paid',
            'status' => 'paid',
        ]);

        return redirect()->route('orders.index')->with('success', 'Pembayaran berhasil diterima. Pesanan Anda sedang diproses.');
    }
}
