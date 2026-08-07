<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Order::create([
                'user_id' => $i,
                'total_amount' => 1000000 + ($i * 100000),
                'status' => 'paid',
            ]);
        }
    }
}
