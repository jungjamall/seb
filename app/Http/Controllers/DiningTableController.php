<?php

namespace App\Http\Controllers;

use App\Models\DiningTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiningTableController extends Controller
{
    public function index()
    {
        $tables = DiningTable::orderBy('type')->orderBy('name')->get();
        return view('seller.tables.index', compact('tables'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'type' => 'required|in:dine_in,take_away',
        ]);

        $slug = Str::slug($validated['name']) . '-' . strtolower(Str::random(3));

        DiningTable::create([
            'name'      => $validated['name'],
            'slug'      => $slug,
            'type'      => $validated['type'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Titik QR Meja / Kasir berhasil dibuat!');
    }

    public function toggle(DiningTable $table)
    {
        $table->update(['is_active' => !$table->is_active]);
        return back()->with('success', "Status QR {$table->name} diperbarui.");
    }

    public function destroy(DiningTable $table)
    {
        $table->delete();
        return back()->with('success', 'Titik QR berhasil dihapus.');
    }
}
