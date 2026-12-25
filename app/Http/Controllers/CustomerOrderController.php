<?php

namespace App\Http\Controllers;

use App\Models\DiningTable;
use App\Models\Order;
use App\Models\Product;
use App\Models\Topping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    public function landingQr()
    {
        $tables = DiningTable::where('is_active', true)->get();
        return view('customer.qr_hub', compact('tables'));
    }

    public function menu(Request $request, DiningTable $table)
    {
        if (!$table->is_active) {
            abort(404, 'QR Meja sedang tidak aktif.');
        }

        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        $sort = $request->get('sort', 'default');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('category')->orderBy('name');
        }

        $products = $query->get();
        $toppings = Topping::where('stock', '>', 0)->orderBy('name')->get();
        $cart = session()->get("cart_{$table->slug}", []);

        return view('customer.menu', compact('table', 'products', 'toppings', 'cart'));
    }

    public function addToCart(Request $request, DiningTable $table)
    {
        $validated = $request->validate([
            'product_id'  => 'required|exists:products,id',
            'spicy_level' => 'required|integer|min:0|max:5',
            'quantity'    => 'required|integer|min:1|max:20',
            'toppings'    => 'nullable|array',
            'toppings.*'  => 'exists:toppings,id',
            'notes'       => 'nullable|string|max:150',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['stock' => "Stok {$product->name} hanya tersisa {$product->stock} porsi."]);
        }

        $selectedToppings = Topping::whereIn('id', $validated['toppings'] ?? [])->get();
        foreach ($selectedToppings as $top) {
            if ($top->stock < $validated['quantity']) {
                return back()->withErrors(['stock' => "Stok topping {$top->name} tidak mencukupi."]);
            }
        }

        $toppingTotal = $selectedToppings->sum('price');
        $unitPrice = $product->price + $toppingTotal;
        $subtotal = $unitPrice * $validated['quantity'];

        $cart = session()->get("cart_{$table->slug}", []);
        $cart[] = [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'category'     => $product->category,
            'base_price'   => $product->price,
            'spicy_level'  => $product->category === 'seblak' ? (int) $validated['spicy_level'] : 0,
            'toppings'     => $selectedToppings->map(fn($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'price' => $t->price
            ])->toArray(),
            'quantity'     => (int) $validated['quantity'],
            'unit_price'   => $unitPrice,
            'subtotal'     => $subtotal,
            'notes'        => $validated['notes'] ?: '-',
        ];

        session()->put("cart_{$table->slug}", $cart);

        return back()->with('success', "{$product->name} berhasil ditambahkan ke keranjang!");
    }

    public function removeFromCart(DiningTable $table, int $index)
    {
        $cart = session()->get("cart_{$table->slug}", []);
        if (isset($cart[$index])) {
            unset($cart[$index]);
            session()->put("cart_{$table->slug}", array_values($cart));
        }
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request, DiningTable $table)
    {
        $request->validate([
            'customer_name' => 'required|string|min:2|max:50',
        ], [
            'customer_name.required' => 'Nama pemesan wajib diisi agar kasir & pelayan mudah memanggil.'
        ]);

        $cart = session()->get("cart_{$table->slug}", []);
        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Keranjang pesanan masih kosong!']);
        }

        try {
            $order = DB::transaction(function () use ($request, $table, $cart) {
                $totalPrice = collect($cart)->sum('subtotal');

                $order = Order::create([
                    'order_code'      => 'SBK-' . strtoupper(Str::random(6)),
                    'dining_table_id' => $table->id,
                    'order_type'      => $table->type,
                    'customer_name'   => $request->customer_name,
                    'total_price'     => $totalPrice,
                    'payment_status'  => 'unpaid',
                    'order_status'    => 'pending',
                ]);

                foreach ($cart as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->name} baru saja habis.");
                    }

                    $orderItem = $order->items()->create([
                        'product_id'  => $product->id,
                        'spicy_level' => $item['spicy_level'],
                        'quantity'    => $item['quantity'],
                        'unit_price'  => $item['unit_price'],
                        'subtotal'    => $item['subtotal'],
                        'notes'       => $item['notes'],
                    ]);

                    $product->decrement('stock', $item['quantity']);

                    foreach ($item['toppings'] as $top) {
                        $toppingModel = Topping::lockForUpdate()->findOrFail($top['id']);
                        if ($toppingModel->stock < $item['quantity']) {
                            throw new \Exception("Stok topping {$toppingModel->name} baru saja habis.");
                        }
                        $orderItem->toppings()->attach($toppingModel->id, ['price' => $top['price']]);
                        $toppingModel->decrement('stock', $item['quantity']);
                    }
                }

                session()->forget("cart_{$table->slug}");
                return $order;
            });
        } catch (\Exception $e) {
            return back()->withErrors(['checkout' => $e->getMessage()]);
        }

        return redirect()->route('order.status', $order->order_code)
            ->with('success', 'Pesanan berhasil dikirim! Tunjukkan kode pesanan ke kasir untuk pembayaran.');
    }

    public function status(Order $order)
    {
        $order->load(['diningTable', 'items.product', 'items.toppings']);
        return view('customer.status', compact('order'));
    }
}
