<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            Product::create([
                'category_id' => $i,
                'name' => 'Sản phẩm nội thất ' . $i,
                'description' => 'Sản phẩm nội thất mẫu số ' . $i,
                'price' => 500000 + ($i * 100000),
                'quantity' => 50,
                'image' => null,
            ]);
        }
    }
}
