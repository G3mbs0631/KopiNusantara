<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Models\User;

class AdminController extends Controller
{
    public function index(): View
    {
        $manualSetting = Setting::where('key', 'total_sales')->first();
        $manualRevenue = $manualSetting && $manualSetting->value !== null ? (int) $manualSetting->value : null;
        $paidRevenue = Order::whereIn('status', ['paid', 'completed'])->sum('total');
        $totalRevenue = $manualRevenue !== null ? $manualRevenue : (int) $paidRevenue;
        $totalProducts = Product::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $recentOrders = Order::with('user', 'items.product')->latest()->take(5)->get();

        return view('admin.dashboard', [
            'totalRevenue' => $totalRevenue,
            'totalProducts' => $totalProducts,
            'pendingOrders' => $pendingOrders,
            'totalCustomers' => $totalCustomers,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function updateSales(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'total_sales' => ['required', 'integer', 'min:0'],
        ]);

        Setting::updateOrCreate(
            ['key' => 'total_sales'],
            ['value' => (int) $data['total_sales']]
        );

        return redirect()->route('admin.dashboard')->with('success', 'Total penjualan berhasil diperbarui.');
    }

    public function products(): View
    {
        $products = Product::latest()->get();

        return view('admin.products.index', [
            'products' => $products,
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price_500g' => ['required', 'integer', 'min:1'],
            'price_1kg' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'origin' => ['required', 'string', 'max:255'],
            'roast_level' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url'],
            'featured' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        } else {
            return back()->withErrors(['image' => 'Silakan unggah foto produk atau masukkan URL gambar.'])->withInput();
        }

        $data['price'] = (int) $data['price_500g'];

        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 2;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;
        $data['featured'] = $request->boolean('featured');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price_500g' => ['required', 'integer', 'min:1'],
            'price_1kg' => ['required', 'integer', 'min:1'],
            'stock' => ['required', 'integer', 'min:0'],
            'origin' => ['required', 'string', 'max:255'],
            'roast_level' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url'],
            'featured' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && str_contains($product->image, '/storage/products/')) {
                $oldPath = str_replace('/storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->input('image_url');
        } else {
            $data['image'] = $product->image;
        }

        $data['price'] = (int) $data['price_500g'];

        $baseSlug = Str::slug($data['name']);
        $slug = $baseSlug;
        $counter = 2;

        while (Product::where('slug', $slug)->whereKeyNot($product->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $data['slug'] = $slug;
        $data['featured'] = $request->boolean('featured');

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function inventory(): View
    {
        $products = Product::latest()->get();

        return view('admin.inventory', [
            'products' => $products,
            'availableStock' => $products->where('stock', '>', 5)->count(),
            'lowStock' => $products->where('stock', '>', 0)->where('stock', '<=', 5)->count(),
            'outOfStock' => $products->where('stock', 0)->count(),
        ]);
    }

    public function orders(): View
    {
        $orders = Order::with(['user', 'items.product', 'payments'])->latest()->get();

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function orderDetail(Order $order): View
    {
        $order->load(['user', 'items.product', 'payments']);

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }

    public function updateOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,paid,completed,cancelled'],
        ]);

        $order->update(['status' => $data['status']]);

        if (in_array($data['status'], ['paid', 'completed'], true)) {
            $order->update(['payment_status' => 'paid']);
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function customers(): View
    {
        $customers = User::where('role', 'customer')->withCount('orders')->latest()->get();

        return view('admin.customers', [
            'customers' => $customers,
        ]);
    }

    public function reports(Request $request): View
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $paidOrders = Order::with(['user', 'items.product'])
            ->whereIn('status', ['paid', 'completed'])
            ->when($startDate, fn ($query) => $query->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('created_at', '<=', $endDate))
            ->latest()
            ->get();

        return view('admin.reports', [
            'orders' => $paidOrders,
            'totalSales' => $paidOrders->sum('total'),
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'admin' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,' . Auth::id()],
        ]);

        Auth::user()->update($data);

        return redirect()->route('admin.settings')->with('success', 'Profil Admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        Auth::user()->update([
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('admin.settings')->with('success', 'Password Admin berhasil diperbarui.');
    }
}
