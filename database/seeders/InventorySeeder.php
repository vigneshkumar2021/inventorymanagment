<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $p1 = \App\Models\Product::create(['name' => 'Laptop', 'base_price' => 1000]);
        $p2 = \App\Models\Product::create(['name' => 'Mouse', 'base_price' => 20]);
        $p3 = \App\Models\Product::create(['name' => 'Keyboard', 'base_price' => 50]);

        $w1 = \App\Models\Warehouse::create(['name' => 'Main Warehouse', 'latitude' => 40.7128, 'longitude' => -74.0060]);
        $w2 = \App\Models\Warehouse::create(['name' => 'Sub Warehouse', 'latitude' => 34.0522, 'longitude' => -118.2437]);

        \App\Models\Stock::create([
            'product_id' => $p1->id,
            'warehouse_id' => $w1->id,
            'quantity' => 5,
            'expires_at' => now()->addDays(5) // Expiring soon!
        ]);

        \App\Models\Stock::create([
            'product_id' => $p2->id,
            'warehouse_id' => $w1->id,
            'quantity' => 150,
            'expires_at' => now()->addMonths(6)
        ]);
    }
}
