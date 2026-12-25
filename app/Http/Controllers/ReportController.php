<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date', now()->toDateString());

        $orders = Order::with(['diningTable', 'handler'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        $totalRevenue  = $orders->where('payment_status', 'paid')->sum('total_price');
        $totalDineIn   = $orders->where('order_type', 'dine_in')->where('payment_status', 'paid')->count();
        $totalTakeAway = $orders->where('order_type', 'take_away')->where('payment_status', 'paid')->count();

        return view('seller.reports.index', compact(
            'orders',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalDineIn',
            'totalTakeAway'
        ));
    }

    public function exportCsv(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->get('end_date', now()->toDateString());

        $orders = Order::with(['diningTable', 'handler'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->latest()
            ->get();

        $filename = "laporan-seblak-{$startDate}-sd-{$endDate}.csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Order', 'Tanggal', 'Jenis', 'Meja/Titik', 'Nama Pelanggan', 'Total (Rp)', 'Pembayaran', 'Status Pesanan', 'Kasir']);

            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_code,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->order_type === 'dine_in' ? 'Dine In' : 'Take Away',
                    $order->diningTable->name ?? '-',
                    $order->customer_name,
                    $order->total_price,
                    strtoupper($order->payment_status),
                    strtoupper($order->order_status),
                    $order->handler->name ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
