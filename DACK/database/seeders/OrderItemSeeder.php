<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OrderItem;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            OrderItem::create([
                'order_id' => $i,
                'product_id' => $i,
                'quantity' => 1,
                'price' => 500000 + ($i * 100000),
            ]);
        }
    }
}