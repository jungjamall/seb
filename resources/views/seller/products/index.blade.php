@extends('layouts.seller')
@section('title', 'Master Menu Seblak — Owner')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-stone-900">Master Data 1: Menu Seblak & Minuman</h1>
    <p class="text-xs text-stone-500">Tambah, ubah harga/stok, atau hapus menu yang tampil di QR Pembeli</p>
</div>

<form action="{{ route('seller.products.store') }}" method="POST" class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 mb-6 grid grid-cols-1 md:grid-cols-5 gap-3">
    @csrf
    <input type="text" name="name" required placeholder="Nama Menu Seblak..." class="border rounded-xl px-3 py-2 text-xs">
    <select name="category" class="border rounded-xl px-3 py-2 text-xs">
        <option value="seblak">Seblak</option>
        <option value="camilan">Camilan</option>
        <option value="minuman">Minuman</option>
    </select>
    <input type="number" name="price" required placeholder="Harga (Rp)" class="border rounded-xl px-3 py-2 text-xs">
    <input type="number" name="stock" required placeholder="Stok Awal" class="border rounded-xl px-3 py-2 text-xs">
    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl py-2">+ Tambah Menu</button>
    <input type="text" name="description" placeholder="Deskripsi singkat isian menu..." class="md:col-span-5 border rounded-xl px-3 py-2 text-xs">
</form>

<div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-hidden">
    <table class="w-full text-left text-xs">
        <thead class="bg-stone-50 border-b text-stone-500 uppercase">
            <tr>
                <th class="p-3.5">Nama Menu</th>
                <th class="p-3.5">Kategori</th>
                <th class="p-3.5">Harga</th>
                <th class="p-3.5">Stok</th>
                <th class="p-3.5">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach($products as $product)
            <tr>
                <form action="{{ route('seller.products.update', $product) }}" method="POST">
                    @csrf @method('PUT')
                    <td class="p-3.5">
                        <input type="text" name="name" value="{{ $product->name }}" class="border rounded-lg px-2 py-1 font-bold w-full">
                        <input type="text" name="description" value="{{ $product->description }}" class="border rounded-lg px-2 py-1 text-[11px] text-stone-500 w-full mt-1">
                    </td>
                    <td class="p-3.5">
                        <select name="category" class="border rounded-lg px-2 py-1">
                            <option value="seblak" @selected($product->category === 'seblak')>Seblak</option>
                            <option value="camilan" @selected($product->category === 'camilan')>Camilan</option>
                            <option value="minuman" @selected($product->category === 'minuman')>Minuman</option>
                        </select>
                    </td>
                    <td class="p-3.5"><input type="number" name="price" value="{{ $product->price }}" class="border rounded-lg px-2 py-1 w-24"></td>
                    <td class="p-3.5"><input type="number" name="stock" value="{{ $product->stock }}" class="border rounded-lg px-2 py-1 w-16"></td>
                    <td class="p-3.5 flex gap-1.5">
                        <button type="submit" class="bg-emerald-600 text-white px-3 py-1.5 rounded-lg font-bold">Simpan</button>
                </form>
                        <form action="{{ route('seller.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus menu ini?')">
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
