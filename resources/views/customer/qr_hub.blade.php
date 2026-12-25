@extends('layouts.customer')
@section('title', 'Simulasi Scan QR Code — Seblak Seuhah Express')

@section('content')
<div class="min-h-screen bg-stone-900 text-white py-10 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 pb-8 border-b border-stone-800">
            <div>
                <span class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">SIMULASI QR CODE ALA MIE GACOAN</span>
                <h1 class="text-3xl font-extrabold mt-2">🔥 Seblak Seuhah Express</h1>
                <p class="text-stone-400 text-sm mt-1">Pilih atau scan QR Code di bawah ini untuk mencoba pemesanan dari sudut pandang pembeli.</p>
            </div>
            <a href="{{ route('login') }}" class="bg-white text-stone-900 hover:bg-orange-400 hover:text-white font-bold text-sm px-5 py-2.5 rounded-xl transition shrink-0">
                Login Penjual (Owner / Kasir) →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5 mt-8">
            @foreach($tables as $table)
                @php
                    $orderUrl = route('order.menu', $table->slug);
                    $qrImage = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($orderUrl);
                @endphp
                <div class="bg-white text-stone-900 rounded-2xl p-5 text-center shadow-xl flex flex-col justify-between">
                    <div>
                        <span class="inline-block text-[11px] font-extrabold uppercase px-2.5 py-1 rounded-full {{ $table->type === 'dine_in' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $table->type === 'dine_in' ? '🍽️ Dine In' : '🛍️ Take Away' }}
                        </span>
                        <h2 class="text-lg font-extrabold mt-2">{{ $table->name }}</h2>
                        <div class="my-4 flex justify-center">
                            <img src="{{ $qrImage }}" alt="QR {{ $table->name }}" class="w-36 h-36 border-4 border-stone-100 rounded-xl">
                        </div>
                    </div>
                    <a href="{{ $orderUrl }}" class="w-full block bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2.5 rounded-xl transition">
                        Buka Halaman Menu →
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
