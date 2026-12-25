@extends('layouts.seller')
@section('title', 'Master Meja & QR Code — Owner')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-stone-900">Master Data 3: Meja & Cetak QR Code</h1>
    <p class="text-xs text-stone-500">Buat QR Code unik untuk setiap meja Dine-In maupun QR Take-Away di area kasir</p>
</div>

<form action="{{ route('seller.tables.store') }}" method="POST" class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
    @csrf
    <input type="text" name="name" required placeholder="Nama Titik (mis: Meja 04 / Kasir Take Away 2)" class="border rounded-xl px-3 py-2 text-xs">
    <select name="type" class="border rounded-xl px-3 py-2 text-xs">
        <option value="dine_in">🍽️ Dine In (Makan di Tempat)</option>
        <option value="take_away">🛍️ Take Away (Area Kasir)</option>
    </select>
    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs rounded-xl py-2">+ Buat Titik QR Baru</button>
</form>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    @foreach($tables as $table)
        @php
            $url = route('order.menu', $table->slug);
            $qr = "https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=" . urlencode($url);
        @endphp
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-stone-200 text-center flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded-full {{ $table->type === 'dine_in' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                    {{ $table->type === 'dine_in' ? 'Dine In' : 'Take Away' }}
                </span>
                <h2 class="font-extrabold text-base mt-2">{{ $table->name }}</h2>
                <img src="{{ $qr }}" alt="QR {{ $table->name }}" class="w-36 h-36 mx-auto my-3 border rounded-xl p-1">
                <a href="{{ $url }}" target="_blank" class="text-[11px] text-blue-600 underline break-all">{{ $url }}</a>
            </div>

            <div class="mt-4 pt-3 border-t flex gap-2 justify-center">
                <form action="{{ route('seller.tables.toggle', $table) }}" method="POST">
                    @csrf @method('PATCH')
                    <button class="text-xs px-3 py-1.5 rounded-lg font-bold {{ $table->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-600' }}">
                        {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                    </button>
                </form>
                <form action="{{ route('seller.tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Hapus QR ini?')">
                    @csrf @method('DELETE')
                    <button class="text-xs px-3 py-1.5 rounded-lg font-bold bg-red-100 text-red-700">Hapus</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
