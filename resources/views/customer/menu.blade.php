@extends('layouts.customer')
@section('title', 'Pesan Seblak — ' . $table->name)

@section('content')
<header class="bg-gradient-to-r from-red-600 to-orange-600 text-white sticky top-0 z-30 shadow-md">
    <div class="max-w-5xl mx-auto px-4 py-3.5 flex justify-between items-center">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-extrabold uppercase px-2.5 py-0.5 rounded-full bg-black/25">
                    {{ $table->type === 'dine_in' ? '🍽️ DINE IN — ' . $table->name : '🛍️ TAKE AWAY (BAWA PULANG)' }}
                </span>
            </div>
            <h1 class="text-lg md:text-xl font-extrabold mt-1">🔥 Seblak Seuhah Express</h1>
        </div>
        <div class="flex items-center gap-2">
            <a href="#keranjang" class="bg-white text-red-600 font-extrabold text-xs px-3.5 py-2 rounded-xl shadow">
                🛒 Keranjang ({{ count($cart) }})
            </a>
            <a href="{{ route('qr.hub') }}" class="hidden sm:inline-block text-xs bg-black/20 hover:bg-black/30 px-3 py-2 rounded-xl">
                Ganti QR
            </a>
        </div>
    </div>
</header>

<div class="max-w-5xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        @if(session('success'))
            <div class="bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="GET" class="bg-white p-3.5 rounded-2xl shadow-sm border border-stone-200 grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama seblak..."
                class="border border-stone-300 rounded-xl px-3.5 py-2 text-sm focus:ring-2 focus:ring-red-500 outline-none">

            <select name="category" onchange="this.form.submit()" class="border border-stone-300 rounded-xl px-3 py-2 text-sm bg-white">
                <option value="all">Semua Kategori</option>
                <option value="seblak" @selected(request('category') === 'seblak')>🍲 Varian Seblak</option>
                <option value="camilan" @selected(request('category') === 'camilan')>🥟 Camilan</option>
                <option value="minuman" @selected(request('category') === 'minuman')>🥤 Minuman</option>
            </select>

            <select name="sort" onchange="this.form.submit()" class="border border-stone-300 rounded-xl px-3 py-2 text-sm bg-white">
                <option value="default">Urutan Rekomendasi</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga Terendah</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga Tertinggi</option>
            </select>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse($products as $product)
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-stone-200 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-red-50 text-red-600">
                                {{ $product->category }}
                            </span>
                            <span class="text-xs font-semibold {{ $product->stock > 0 ? 'text-stone-500' : 'text-red-600 font-bold' }}">
                                {{ $product->stock > 0 ? 'Stok: ' . $product->stock : 'Habis' }}
                            </span>
                        </div>
                        <h2 class="font-extrabold text-base text-stone-900 mt-1.5">{{ $product->name }}</h2>
                        <p class="text-xs text-stone-500 mt-1 leading-relaxed">{{ $product->description }}</p>
                        <p class="text-red-600 font-extrabold text-lg mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>

                    @if($product->stock > 0)
                        <form action="{{ route('order.cart.add', $table->slug) }}" method="POST" class="mt-4 pt-3 border-t border-stone-100 space-y-2.5">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            @if($product->category === 'seblak')
                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">🌶️ Level Pedas:</label>
                                    <select name="spicy_level" class="w-full text-xs border border-stone-300 rounded-lg p-2 bg-stone-50 font-medium">
                                        <option value="0">Level 0 — Original Gurih (Tanpa Cabai)</option>
                                        <option value="1">Level 1 — Pedas Santai</option>
                                        <option value="2">Level 2 — Pedas Sedang</option>
                                        <option value="3">Level 3 — Pedas Nampol (Favorit)</option>
                                        <option value="4">Level 4 — Super Seuhah</option>
                                        <option value="5">Level 5 — Pedas Ekstrem</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">🥟 Ekstra Topping (Opsional):</label>
                                    <div class="max-h-24 overflow-y-auto space-y-1 p-2 bg-stone-50 rounded-lg border border-stone-200">
                                        @foreach($toppings as $topping)
                                            <label class="flex items-center justify-between text-[11px] cursor-pointer">
                                                <span class="flex items-center gap-1.5">
                                                    <input type="checkbox" name="toppings[]" value="{{ $topping->id }}" class="rounded text-red-600">
                                                    <span>{{ $topping->name }}</span>
                                                </span>
                                                <span class="font-semibold text-stone-600">+Rp {{ number_format($topping->price, 0, ',', '.') }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <input type="hidden" name="spicy_level" value="0">
                            @endif

                            <div class="flex gap-2">
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                    class="w-16 text-center text-xs font-bold border border-stone-300 rounded-lg py-2">
                                <input type="text" name="notes" placeholder="Catatan (mis: kuah dipisah)"
                                    class="flex-1 text-xs border border-stone-300 rounded-lg px-2.5 py-2">
                            </div>

                            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2.5 rounded-xl transition">
                                + Masukkan Keranjang
                            </button>
                        </form>
                    @else
                        <button disabled class="mt-4 w-full bg-stone-200 text-stone-500 font-bold text-xs py-2.5 rounded-xl cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </div>
            @empty
                <div class="col-span-2 bg-white p-8 rounded-2xl text-center text-stone-500 text-sm">
                    Menu yang kamu cari tidak ditemukan.
                </div>
            @endforelse
        </div>
    </div>

    <div id="keranjang" class="lg:col-span-1">
        <div class="bg-white rounded-2xl p-5 shadow-md border border-red-200 sticky top-24">
            <div class="flex justify-between items-center pb-3 border-b border-stone-100">
                <h2 class="font-extrabold text-base text-stone-900">🛒 Keranjang Kamu</h2>
                <span class="text-xs font-bold bg-red-100 text-red-700 px-2.5 py-0.5 rounded-full">
                    {{ $table->type === 'dine_in' ? $table->name : 'Take Away' }}
                </span>
            </div>

            @if(empty($cart))
                <div class="py-8 text-center text-xs text-stone-400">
                    Keranjang masih kosong.<br>Pilih menu seblak di samping untuk mulai memesan.
                </div>
            @else
                <div class="divide-y divide-stone-100 max-h-80 overflow-y-auto my-2">
                    @foreach($cart as $idx => $item)
                        <div class="py-3 flex justify-between items-start gap-2">
                            <div class="text-xs">
                                <p class="font-bold text-stone-900">
                                    {{ $item['quantity'] }}x {{ $item['product_name'] }}
                                    @if($item['category'] === 'seblak')
                                        <span class="ml-1 bg-orange-100 text-orange-800 px-1.5 py-0.5 rounded text-[10px]">Lv.{{ $item['spicy_level'] }}</span>
                                    @endif
                                </p>
                                @if(!empty($item['toppings']))
                                    <p class="text-[11px] text-stone-500 mt-0.5">
                                        + {{ collect($item['toppings'])->pluck('name')->implode(', ') }}
                                    </p>
                                @endif
                                @if($item['notes'] !== '-')
                                    <p class="text-[11px] italic text-stone-400">Catatan: {{ $item['notes'] }}</p>
                                @endif
                                <p class="font-extrabold text-red-600 mt-1">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                            </div>
                            <form action="{{ route('order.cart.remove', [$table->slug, $idx]) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-stone-400 hover:text-red-600 font-bold">✕</button>
                            </form>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-stone-200 pt-3 mt-2 space-y-3">
                    <div class="flex justify-between items-center font-extrabold text-sm">
                        <span>Total Bayar</span>
                        <span class="text-lg text-red-600">Rp {{ number_format(collect($cart)->sum('subtotal'), 0, ',', '.') }}</span>
                    </div>

                    <form action="{{ route('order.checkout', $table->slug) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Nama Pemesan *</label>
                            <input type="text" name="customer_name" required placeholder="Contoh: Budi"
                                class="w-full border border-stone-300 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-red-500 outline-none">
                        </div>
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs py-3 rounded-xl shadow-lg transition">
                            Konfirmasi Pesanan Sekarang →
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
