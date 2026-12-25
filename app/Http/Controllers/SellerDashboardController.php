<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Topping;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $todayOrders = Order::whereDate('created_at', today())->count();
        $todayRevenue = Order::whereDate('created_at', today())->where('payment_status', 'paid')->sum('total_price');
        $activeOrdersCount = Order::whereIn('order_status', ['pending', 'cooking', 'ready'])->count();
        $lowStockProducts = Product::where('stock', '<=', 10)->get();
        $lowStockToppings = Topping::where('stock', '<=', 10)->get();

        $recentOrders = Order::with(['diningTable', 'items.product', 'items.toppings'])
            ->whereIn('order_status', ['pending', 'cooking', 'ready'])
            ->latest()
            ->take(10)
            ->get();

        return view('seller.dashboard', compact(
            'todayOrders',
            'todayRevenue',
            'activeOrdersCount',
            'lowStockProducts',
            'lowStockToppings',
            'recentOrders'
        ));
    }
}
