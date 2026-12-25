<?php

namespace App\Http\Controllers;

use App\Models\Topping;
use Illuminate\Http\Request;

class ToppingController extends Controller
{
    public function index()
    {
        $toppings = Topping::orderBy('name')->get();
        return view('seller.toppings.index', compact('toppings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'price' => 'required|integer|min:500',
            'stock' => 'required|integer|min:0',
        ]);

        Topping::create($validated);
        return back()->with('success', 'Topping baru berhasil ditambahkan!');
    }

    public function update(Request $request, Topping $topping)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:100',
            'price' => 'required|integer|min:500',
            'stock' => 'required|integer|min:0',
        ]);

        $topping->update($validated);
        return back()->with('success', "Topping {$topping->name} diperbarui!");
    }

    public function destroy(Topping $topping)
    {
        $topping->delete();
        return back()->with('success', 'Topping berhasil dihapus.');
    }
}
