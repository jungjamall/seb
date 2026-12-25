<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Penjual — Seblak Seuhah')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-stone-100 text-stone-800 antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="w-full md:w-64 bg-stone-900 text-white flex flex-col justify-between shrink-0">
            <div>
                <div class="p-5 border-b border-stone-800 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-400">POS & Kitchen</span>
                        <h1 class="text-lg font-extrabold text-white">🔥 Seblak Seuhah</h1>
                    </div>
                    <a href="{{ route('qr.hub') }}" target="_blank" class="text-xs bg-stone-800 hover:bg-stone-700 px-2.5 py-1 rounded-lg text-stone-300">
                        QR Hub ↗
                    </a>
                </div>

                <nav class="p-4 space-y-1.5 text-sm">
                    <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium {{ request()->routeIs('seller.dashboard') ? 'bg-red-600 text-white' : 'text-stone-300 hover:bg-stone-800' }}">
                        <span>📊</span> Dashboard Ringkas
                    </a>
                    <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium {{ request()->routeIs('seller.orders.*') ? 'bg-red-600 text-white' : 'text-stone-300 hover:bg-stone-800' }}">
                        <span>🧾</span> Pesanan Masuk
                    </a>

                    @if(auth()->user()->isOwner())
                        <div class="pt-4 pb-1 px-3.5 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                            Master Data (Owner)
                        </div>
                        <a href="{{ route('seller.products.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium {{ request()->routeIs('seller.products.*') ? 'bg-red-600 text-white' : 'text-stone-300 hover:bg-stone-800' }}">
                            <span>🍲</span> Menu Seblak & Minum
                        </a>
                        <a href="{{ route('seller.toppings.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium {{ request()->routeIs('seller.toppings.*') ? 'bg-red-600 text-white' : 'text-stone-300 hover:bg-stone-800' }}">
                            <span>🥟</span> Ekstra Topping
                        </a>
                        <a href="{{ route('seller.tables.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium {{ request()->routeIs('seller.tables.*') ? 'bg-red-600 text-white' : 'text-stone-300 hover:bg-stone-800' }}">
                            <span>📱</span> Meja & Cetak QR
                        </a>
                        <div class="pt-4 pb-1 px-3.5 text-[11px] font-bold uppercase tracking-wider text-stone-500">
                            Keuangan
                        </div>
                        <a href="{{ route('seller.reports.index') }}" class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl font-medium {{ request()->routeIs('seller.reports.*') ? 'bg-red-600 text-white' : 'text-stone-300 hover:bg-stone-800' }}">
                            <span>📈</span> Laporan Penjualan
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-stone-800 bg-stone-950/50">
                <div class="mb-3">
                    <p class="text-xs font-bold text-white">{{ auth()->user()->name }}</p>
                    <span class="inline-block mt-0.5 text-[10px] uppercase font-bold px-2 py-0.5 rounded bg-orange-500/20 text-orange-300">
                        Role: {{ auth()->user()->role }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-center text-xs font-semibold bg-stone-800 hover:bg-red-600 text-stone-200 hover:text-white py-2 rounded-lg transition">
                        Keluar (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-5 md:p-8 overflow-y-auto">
            @if(session('success'))
                <div class="mb-5 bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 bg-red-100 border border-red-400 text-red-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc pl-4">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
