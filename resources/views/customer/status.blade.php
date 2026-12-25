@extends('layouts.customer')
@section('title', 'Struk & Status Pesanan ' . $order->order_code)

@section('content')
<div class="min-h-screen bg-stone-100 py-8 px-4">
    <div class="max-w-lg mx-auto bg-white rounded-3xl shadow-lg border border-stone-200 overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-orange-600 text-white p-6 text-center">
            <span class="text-xs uppercase tracking-widest bg-black/20 px-3 py-1 rounded-full font-bold">
                {{ $order->order_type === 'dine_in' ? '🍽️ DINE IN — ' . $order->diningTable->name : '🛍️ TAKE AWAY' }}
            </span>
            <h1 class="text-3xl font-extrabold mt-3 tracking-wide">{{ $order->order_code }}</h1>
            <p class="text-xs opacity-90 mt-1">Pemesan: <strong>{{ $order->customer_name }}</strong></p>
        </div>

        <div class="p-6 space-y-5">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 text-xs p-3 rounded-xl font-medium">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-2 gap-3 text-center">
                <div class="p-3 rounded-2xl border {{ $order->payment_status === 'paid' ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }}">
                    <p class="text-[11px] text-stone-500 font-semibold">Status Pembayaran</p>
                    <p class="text-sm font-extrabold mt-0.5 {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                        {{ $order->payment_status === 'paid' ? 'LUNAS ✅' : 'BELUM BAYAR (KE KASIR)' }}
                    </p>
                </div>
                <div class="p-3 rounded-2xl bg-stone-50 border border-stone-200">
                    <p class="text-[11px] text-stone-500 font-semibold">Status Dapur</p>
                    <p class="text-sm font-extrabold mt-0.5 text-red-600 uppercase">
                        @switch($order->order_status)
                            @case('pending') ⏳ Menunggu Antrean @break
                            @case('cooking') 🔥 Sedang Dimasak @break
                            @case('ready') 🔔 Siap Diambil/Diantar @break
                            @case('completed') 🎉 Selesai @break
                            @default ❌ Dibatalkan
                        @endswitch
                    </p>
                </div>
            </div>

            <div>
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-stone-400 mb-2">Rincian Pesanan</h2>
                <div class="divide-y divide-stone-100 border-t border-b border-stone-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex justify-between text-xs">
                            <div>
                                <p class="font-bold text-stone-900">
                                    {{ $item->quantity }}x {{ $item->product->name }}
                                    @if($item->product->category === 'seblak')
                                        <span class="text-red-600">(Level {{ $item->spicy_level }})</span>
                                    @endif
                                </p>
                                @if($item->toppings->count())
                                    <p class="text-stone-500 text-[11px]">Topping: {{ $item->toppings->pluck('name')->implode(', ') }}</p>
                                @endif
                                @if($item->notes && $item->notes !== '-')
                                    <p class="text-stone-400 italic text-[11px]">Catatan: {{ $item->notes }}</p>
                                @endif
                            </div>
                            <span class="font-bold text-stone-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex justify-between items-center pt-3 font-extrabold text-base">
                    <span>Total Tagihan</span>
                    <span class="text-red-600 text-xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="flex gap-2 pt-2">
                <button onclick="window.location.reload()" class="flex-1 bg-stone-900 hover:bg-stone-800 text-white font-bold text-xs py-3 rounded-xl">
                    🔄 Refresh Status
                </button>
                <a href="{{ route('order.menu', $order->diningTable->slug) }}" class="flex-1 text-center bg-red-100 hover:bg-red-200 text-red-700 font-bold text-xs py-3 rounded-xl">
                    + Pesan Lagi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
