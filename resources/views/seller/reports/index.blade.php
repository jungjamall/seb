@extends('layouts.seller')
@section('title', 'Laporan Penjualan — Owner')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Laporan Penjualan & Export CSV</h1>
        <p class="text-xs text-stone-500">Rekap transaksi Dine-In dan Take-Away berdasarkan periode tanggal</p>
    </div>
    <a href="{{ route('seller.reports.csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
       class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow">
        📥 Download Laporan CSV
    </a>
</div>

<form method="GET" class="bg-white p-4 rounded-2xl shadow-sm border border-stone-200 mb-6 flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-[11px] font-bold text-stone-600 mb-1">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $startDate }}" class="border rounded-xl px-3 py-2 text-xs">
    </div>
    <div>
        <label class="block text-[11px] font-bold text-stone-600 mb-1">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $endDate }}" class="border rounded-xl px-3 py-2 text-xs">
    </div>
    <button type="submit" class="bg-stone-900 text-white font-bold text-xs px-5 py-2.5 rounded-xl">Tampilkan</button>
</form>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Total Pendapatan Lunas</p>
        <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Transaksi Dine-In Lunas</p>
        <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ $totalDineIn }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200">
        <p class="text-xs text-stone-500">Transaksi Take-Away Lunas</p>
        <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ $totalTakeAway }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-stone-50 border-b text-stone-500 uppercase">
            <tr>
                <th class="p-3.5">Kode</th>
                <th class="p-3.5">Waktu</th>
                <th class="p-3.5">Jenis / Meja</th>
                <th class="p-3.5">Pelanggan</th>
                <th class="p-3.5">Total</th>
                <th class="p-3.5">Pembayaran</th>
                <th class="p-3.5">Kasir</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">
            @foreach($orders as $order)
            <tr>
                <td class="p-3.5 font-bold">{{ $order->order_code }}</td>
                <td class="p-3.5">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                <td class="p-3.5">{{ $order->diningTable->name ?? '-' }}</td>
                <td class="p-3.5">{{ $order->customer_name }}</td>
                <td class="p-3.5 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="p-3.5">
                    <span class="px-2 py-0.5 rounded font-bold text-[10px] {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ strtoupper($order->payment_status) }}
                    </span>
                </td>
                <td class="p-3.5 text-stone-500">{{ $order->handler->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
