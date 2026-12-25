@extends('layouts.seller')
@section('title', 'Master Topping Seblak — Owner')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-stone-900">Master Data 2: Ekstra Topping</h1>
    <p class="text-xs text-stone-500">Kelola pilihan topping tambahan seperti ceker, tulang rangu, dumpling, dan cuanki</p>
</div>

<form action="{{ route('seller.toppings.store') }}" method="POST" class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3">
    @csrf
    <input type="text" name="name" required placeholder="Nama Topping..." class="border rounded-xl px-3 py-2 text-xs">
    <input type="number" name="price" required placeholder="Harga Tambahan (Rp)" class="border rounded-xl px-3 py-2 text-xs">
    <input type="number" name="stock" required placeholder="Stok" class="border rounded-xl px-3 py-2 text-xs">
    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl py-2">+ Tambah Topping</button>
</form>

<div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
    <table class="w-full text-left text-xs">
        <thead class="bg-stone-50 border-b text-stone-500 uppercase">
            <tr>
                <th class="p-3.5">Nama Topping</th>
                <th class="p-3.5">Harga</th>
                <th class="p-3.5">Stok</th>
                <th class="p-3.5">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach($toppings as $topping)
            <tr>
                <form action="{{ route('seller.toppings.update', $topping) }}" method="POST">
                    @csrf @method('PUT')
                    <td class="p-3.5"><input type="text" name="name" value="{{ $topping->name }}" class="border rounded-lg px-2 py-1 font-bold w-full"></td>
                    <td class="p-3.5"><input type="number" name="price" value="{{ $topping->price }}" class="border rounded-lg px-2 py-1 w-28"></td>
                    <td class="p-3.5"><input type="number" name="stock" value="{{ $topping->stock }}" class="border rounded-lg px-2 py-1 w-20"></td>
                    <td class="p-3.5 flex gap-1.5">
                        <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg font-bold">Simpan</button>
                </form>
                        <form action="{{ route('seller.toppings.destroy', $topping) }}" method="POST" onsubmit="return confirm('Hapus topping ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-100 text-red-700 px-3 py-1.5 rounded-lg font-bold">Hapus</button>
                        </form>
                    </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
