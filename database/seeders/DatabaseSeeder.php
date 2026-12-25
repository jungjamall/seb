<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\DiningTable;
use App\Models\Product;
use App\Models\Topping;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['email' => 'owner@seblak.test'],
            [
                'name' => 'Kang Akbar (Owner)',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        $staff = User::updateOrCreate(
            ['email' => 'staff@seblak.test'],
            [
                'name' => 'Teh Kayyis (Kasir & Dapur)',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        $meja1 = DiningTable::updateOrCreate(['slug' => 'meja-01'], ['name' => 'Meja 01', 'type' => 'dine_in', 'is_active' => true]);
        DiningTable::updateOrCreate(['slug' => 'meja-02'], ['name' => 'Meja 02', 'type' => 'dine_in', 'is_active' => true]);
        DiningTable::updateOrCreate(['slug' => 'meja-03'], ['name' => 'Meja 03', 'type' => 'dine_in', 'is_active' => true]);
        $takeAway = DiningTable::updateOrCreate(['slug' => 'take-away'], ['name' => 'Kasir (Take Away)', 'type' => 'take_away', 'is_active' => true]);

        $p1 = Product::updateOrCreate(['name' => 'Seblak Original Kencur'], [
            'category' => 'seblak',
            'price' => 12000,
            'stock' => 45,
            'description' => 'Kerupuk aci warna-warni, makaroni, sawi hijau, telur kocok, dan kuah cikur autentik.'
        ]);
        $p2 = Product::updateOrCreate(['name' => 'Seblak Komplit Tulang Rangu'], [
            'category' => 'seblak',
            'price' => 18000,
            'stock' => 35,
            'description' => 'Seblak original ditambah tulang rangu sapi renyah, ceker empuk, dan batagor kering.'
        ]);
        Product::updateOrCreate(['name' => 'Seblak Seafood Suki'], [
            'category' => 'seblak',
            'price' => 22000,
            'stock' => 25,
            'description' => 'Isian dumpling keju, chikuwa, odeng ikan, crabstick, dan kuah pedas gurih.'
        ]);
        Product::updateOrCreate(['name' => 'Cireng Banjur Kuah Seblak'], [
            'category' => 'camilan',
            'price' => 10000,
            'stock' => 40,
            'description' => 'Cireng crispy disiram kuah seblak pedas daun jeruk.'
        ]);
        $p5 = Product::updateOrCreate(['name' => 'Es Teh Manis Jumbo'], [
            'category' => 'minuman',
            'price' => 5000,
            'stock' => 100,
            'description' => 'Teh melati dingin ukuran jumbo penawar pedas.'
        ]);
        Product::updateOrCreate(['name' => 'Es Jeruk Peras Segar'], [
            'category' => 'minuman',
            'price' => 7000,
            'stock' => 80,
            'description' => 'Perasan jeruk murni dingin tanpa pemanis buatan.'
        ]);

        $t1 = Topping::updateOrCreate(['name' => 'Ceker Ayam Empuk (2 pcs)'], ['price' => 4000, 'stock' => 60]);
        $t2 = Topping::updateOrCreate(['name' => 'Tulang Rangu Sapi'], ['price' => 5000, 'stock' => 50]);
        $t3 = Topping::updateOrCreate(['name' => 'Dumpling Keju (2 pcs)'], ['price' => 4000, 'stock' => 70]);
        Topping::updateOrCreate(['name' => 'Cuanki Lidah (2 pcs)'], ['price' => 3000, 'stock' => 80]);
        Topping::updateOrCreate(['name' => 'Telur Kocok Ekstra'], ['price' => 3000, 'stock' => 90]);

        if (Order::count() === 0) {
            $order1 = Order::create([
                'order_code' => 'SBK-DEMO01',
                'dining_table_id' => $meja1->id,
                'order_type' => 'dine_in',
                'customer_name' => 'Rizky Adhittya',
                'total_price' => 27000,
                'payment_status' => 'paid',
                'order_status' => 'completed',
                'handled_by' => $staff->id,
            ]);
            $item1 = $order1->items()->create([
                'product_id' => $p2->id,
                'spicy_level' => 3,
                'quantity' => 1,
                'unit_price' => 22000,
                'subtotal' => 22000,
                'notes' => 'Kuah agak banyak',
            ]);
            $item1->toppings()->attach($t1->id, ['price' => 4000]);
            $order1->items()->create([
                'product_id' => $p5->id,
                'spicy_level' => 0,
                'quantity' => 1,
                'unit_price' => 5000,
                'subtotal' => 5000,
                'notes' => '-',
            ]);

            $order2 = Order::create([
                'order_code' => 'SBK-DEMO02',
                'dining_table_id' => $takeAway->id,
                'order_type' => 'take_away',
                'customer_name' => 'Naila Anindia',
                'total_price' => 21000,
                'payment_status' => 'unpaid',
                'order_status' => 'pending',
            ]);
            $item2 = $order2->items()->create([
                'product_id' => $p1->id,
                'spicy_level' => 4,
                'quantity' => 1,
                'unit_price' => 21000,
                'subtotal' => 21000,
                'notes' => 'Pisah kuah buat dibawa pulang',
            ]);
            $item2->toppings()->attach([$t2->id => ['price' => 5000], $t3->id => ['price' => 4000]]);
        }
    }
}
