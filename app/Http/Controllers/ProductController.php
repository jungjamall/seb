<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        $products = $query->orderBy('category')->orderBy('name')->get();
        return view('seller.products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'category'    => 'required|in:seblak,minuman,camilan',
            'price'       => 'required|integer|min:1000',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        Product::create($validated);
        return back()->with('success', 'Menu baru berhasil ditambahkan!');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'category'    => 'required|in:seblak,minuman,camilan',
            'price'       => 'required|integer|min:1000',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        $product->update($validated);
        return back()->with('success', "Menu {$product->name} berhasil diperbarui!");
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Menu berhasil dihapus.');
    }
}
