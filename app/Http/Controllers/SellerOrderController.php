<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Topping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellerOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['diningTable', 'items.product', 'items.toppings', 'handler'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('order_type') && $request->order_type !== 'all') {
            $query->where('order_type', $request->order_type);
        }

        if ($request->filled('order_status') && $request->order_status !== 'all') {
            $query->where('order_status', $request->order_status);
        }

        $orders = $query->paginate(12)->withQueryString();
        return view('seller.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:unpaid,paid',
            'order_status'   => 'required|in:pending,cooking,ready,completed,cancelled',
        ]);

        DB::transaction(function () use ($order, $validated) {
            if ($validated['order_status'] === 'cancelled' && $order->order_status !== 'cancelled') {
                foreach ($order->items as $item) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                    foreach ($item->toppings as $top) {
                        Topping::where('id', $top->id)->increment('stock', $item->quantity);
                    }
                }
            }

            $order->update([
                'payment_status' => $validated['payment_status'],
                'order_status'   => $validated['order_status'],
                'handled_by'     => Auth::id(),
            ]);
        });

        return back()->with('success', "Status pesanan {$order->order_code} berhasil diperbarui!");
    }
}
