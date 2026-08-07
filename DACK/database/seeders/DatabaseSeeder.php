<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 20 User
        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@gmail.com',
                'password' => Hash::make('12345678'),
                'balance' => 10000000,
                'role' => 'user',
            ]);
        }

        // Tạo dữ liệu Category
        $this->call(CategorySeeder::class);

        // Tạo dữ liệu Product
        $this->call(ProductSeeder::class);

        // Tạo dữ liệu Order
        $this->call(OrderSeeder::class);

        // Tạo dữ liệu OrderItem
        $this->call(OrderItemSeeder::class);
    }
}