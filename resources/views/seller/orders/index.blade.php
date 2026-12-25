@extends('layouts.seller')
@section('title', 'Kelola Pesanan Masuk — Seblak Seuhah')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Daftar Semua Pesanan</h1>
        <p class="text-xs text-stone-500">Konfirmasi pembayaran kasir dan perbarui progres masak dapur</p>
    </div>
</div>

<form method="GET" class="bg-white p-4 rounded-2xl shadow-sm border border-stone-200 mb-5 grid grid-cols-1 sm:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode SBK-... / nama..."
        class="border border-stone-300 rounded-xl px-3.5 py-2 text-xs">
    <select name="order_type" class="border border-stone-300 rounded-xl px-3 py-2 text-xs">
        <option value="all">Semua Jenis (Dine-In & Take-Away)</option>
        <option value="dine_in" @selected(request('order_type') === 'dine_in')>🍽️ Dine In</option>
        <option value="take_away" @selected(request('order_type') === 'take_away')>🛍️ Take Away</option>
    </select>
    <select name="order_status" class="border border-stone-300 rounded-xl px-3 py-2 text-xs">
        <option value="all">Semua Status Dapur</option>
        <option value="pending" @selected(request('order_status') === 'pending')>Pending</option>
        <option value="cooking" @selected(request('order_status') === 'cooking')>Dimasak</option>
        <option value="ready" @selected(request('order_status') === 'ready')>Siap</option>
        <option value="completed" @selected(request('order_status') === 'completed')>Selesai</option>
        <option value="cancelled" @selected(request('order_status') === 'cancelled')>Dibatalkan</option>
    </select>
    <button type="submit" class="bg-red-600 text-white font-bold text-xs rounded-xl py-2 hover:bg-red-700">Filter Pesanan</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @foreach($orders as $order)
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-stone-200 flex flex-col justify-between">
        <div>
            <div class="flex justify-between items-start border-b border-stone-100 pb-3">
                <div>
                    <span class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full {{ $order->order_type === 'dine_in' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                        {{ $order->diningTable->name }}
                    </span>
                    <h2 class="text-base font-extrabold text-stone-900 mt-1">{{ $order->order_code }} — {{ $order->customer_name }}</h2>
                    <p class="text-[11px] text-stone-400">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <span class="text-sm font-extrabold text-red-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>

            <div class="py-3 space-y-2 text-xs">
                @foreach($order->items as $item)
                <div class="bg-stone-50 p-2.5 rounded-xl">
                    <p class="font-bold text-stone-800">
                        {{ $item->quantity }}x {{ $item->product->name }}
                        @if($item->product->category === 'seblak')
                            <span class="bg-red-600 text-white text-[10px] px-1.5 py-0.5 rounded ml-1">Level {{ $item->spicy_level }}</span>
                        @endif
                    </p>
                    @if($item->toppings->count())
                        <p class="text-[11px] text-stone-600 mt-0.5">Topping: {{ $item->toppings->pluck('name')->implode(', ') }}</p>
                    @endif
                    @if($item->notes && $item->notes !== '-')
                        <p class="text-[11px] italic text-stone-400">Catatan: {{ $item->notes }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="pt-3 border-t border-stone-100 flex flex-wrap gap-2 items-center">
            @csrf @method('PATCH')
            <select name="payment_status" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-bold">
                <option value="unpaid" @selected($order->payment_status === 'unpaid')>⏳ Belum Bayar</option>
                <option value="paid" @selected($order->payment_status === 'paid')>✅ Sudah Bayar</option>
            </select>
            <select name="order_status" class="border border-stone-300 rounded-lg px-2.5 py-1.5 text-xs font-bold">
                <option value="pending" @selected($order->order_status === 'pending')>Pending</option>
                <option value="cooking" @selected($order->order_status === 'cooking')>Sedang Dimasak</option>
                <option value="ready" @selected($order->order_status === 'ready')>Siap Disajikan</option>
                <option value="completed" @selected($order->order_status === 'completed')>Selesai</option>
                <option value="cancelled" @selected($order->order_status === 'cancelled')>Batalkan (Restock)</option>
            </select>
            <button type="submit" class="ml-auto bg-stone-900 hover:bg-red-600 text-white font-bold text-xs px-4 py-1.5 rounded-lg transition">
                Update
            </button>
        </form>
    </div>
    @endforeach
</div>

<div class="mt-6">
    {{ $orders->links() }}
</div>
@endsection
