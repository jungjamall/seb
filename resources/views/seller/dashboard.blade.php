@extends('layouts.seller')
@section('title', 'Dashboard Penjual — Seblak Seuhah')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-stone-900">Dashboard Operasional</h1>
    <p class="text-xs text-stone-500">Ringkasan penjualan hari ini ({{ now()->translatedFormat('d F Y') }})</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200">
        <p class="text-xs font-semibold text-stone-500">Pesanan Hari Ini</p>
        <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ $todayOrders }} <span class="text-xs font-normal text-stone-400">transaksi</span></p>
    </div>

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200">
        <p class="text-xs font-semibold text-stone-500">Antrean Dapur Aktif</p>
        <p class="text-2xl font-extrabold text-orange-600 mt-1">{{ $activeOrdersCount }} <span class="text-xs font-normal text-stone-400">pesanan</span></p>
    </div>

    @if(auth()->user()->isOwner())
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200">
        <p class="text-xs font-semibold text-stone-500">Omzet Lunas Hari Ini</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
    </div>
    @endif

    <div class="bg-white p-5 rounded-2xl shadow-sm border border-stone-200">
        <p class="text-xs font-semibold text-stone-500">Peringatan Stok Menipis (≤10)</p>
        <p class="text-2xl font-extrabold text-red-600 mt-1">{{ $lowStockProducts->count() + $lowStockToppings->count() }} <span class="text-xs font-normal text-stone-400">item</span></p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-stone-200 p-5">
    <div class="flex justify-between items-center mb-4">
        <h2 class="font-extrabold text-base text-stone-900">🔥 Antrean Pesanan Aktif (Dine-In & Take-Away)</h2>
        <a href="{{ route('seller.orders.index') }}" class="text-xs font-bold text-red-600 hover:underline">Lihat Semua Pesanan →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-stone-50 text-stone-500 uppercase border-b">
                <tr>
                    <th class="py-3 px-3">Kode</th>
                    <th class="py-3 px-3">Jenis / Meja</th>
                    <th class="py-3 px-3">Pelanggan</th>
                    <th class="py-3 px-3">Detail Seblak</th>
                    <th class="py-3 px-3">Total</th>
                    <th class="py-3 px-3">Aksi Kasir & Dapur</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($recentOrders as $order)
                <tr>
                    <td class="py-3 px-3 font-extrabold text-stone-900">{{ $order->order_code }}</td>
                    <td class="py-3 px-3">
                        <span class="px-2 py-0.5 rounded-full font-bold text-[10px] {{ $order->order_type === 'dine_in' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                            {{ $order->diningTable->name }}
                        </span>
                    </td>
                    <td class="py-3 px-3 font-semibold">{{ $order->customer_name }}</td>
                    <td class="py-3 px-3">
                        @foreach($order->items as $item)
                            <div>• {{ $item->quantity }}x {{ $item->product->name }} <strong>(Lv.{{ $item->spicy_level }})</strong></div>
                        @endforeach
                    </td>
                    <td class="py-3 px-3 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="py-3 px-3">
                        <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="flex flex-wrap items-center gap-1.5">
                            @csrf @method('PATCH')
                            <select name="payment_status" class="border rounded-lg px-2 py-1 text-[11px] font-bold {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                <option value="unpaid" @selected($order->payment_status === 'unpaid')>Belum Bayar</option>
                                <option value="paid" @selected($order->payment_status === 'paid')>Lunas</option>
                            </select>
                            <select name="order_status" class="border rounded-lg px-2 py-1 text-[11px]">
                                <option value="pending" @selected($order->order_status === 'pending')>Pending</option>
                                <option value="cooking" @selected($order->order_status === 'cooking')>Dimasak</option>
                                <option value="ready" @selected($order->order_status === 'ready')>Siap</option>
                                <option value="completed" @selected($order->order_status === 'completed')>Selesai</option>
                            </select>
                            <button type="submit" class="bg-stone-900 text-white px-2.5 py-1 rounded-lg font-bold hover:bg-red-600">Simpan</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-6 text-center text-stone-400">Tidak ada antrean pesanan aktif saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
