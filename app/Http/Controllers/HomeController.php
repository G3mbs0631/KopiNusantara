<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::where('featured', true)->latest()->take(4)->get();

        return view('home', [
            'featuredProducts' => $featuredProducts,
        ]);
    }

    public function shop(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('origin', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('shop', [
            'products' => $products,
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        return view('product', [
            'product' => $product,
        ]);
    }
}
