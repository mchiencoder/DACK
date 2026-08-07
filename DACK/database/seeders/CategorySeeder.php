<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Bàn ghế',
            'Tủ quần áo',
            'Giường ngủ',
            'Sofa',
            'Kệ sách',
            'Bàn làm việc',
            'Ghế văn phòng',
            'Tủ giày',
            'Bàn ăn',
            'Ghế ăn',
            'Tủ bếp',
            'Kệ tivi',
            'Tủ trang trí',
            'Đèn trang trí',
            'Thảm',
            'Gương',
            'Nội thất phòng khách',
            'Nội thất phòng ngủ',
            'Nội thất văn phòng',
            'Nội thất nhà bếp',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'description' => 'Danh mục sản phẩm nội thất ' . $name,
            ]);
        }
    }
}
