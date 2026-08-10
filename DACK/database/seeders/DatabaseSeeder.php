<?php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Tạo Danh mục
        $cat1 = Category::create(['name' => 'Bàn Trà & Bàn Sofa', 'description' => 'Các mẫu bàn trà cao cấp cho phòng khách.']);
        $cat2 = Category::create(['name' => 'Ghế Sofa Cao Cấp', 'description' => 'Sofa da, sofa nỉ nhập khẩu.']);
        $cat3 = Category::create(['name' => 'Bàn Làm Việc', 'description' => 'Bàn văn phòng, bàn giám đốc sang trọng.']);

        // 2. Tạo Sản phẩm mẫu (Dùng link ảnh Unsplash để tự động có ảnh đẹp)
        Product::create([
            'name'        => 'Bàn Trà Kính Cường Lực Khung Thép',
            'category_id' => $cat1->id,
            'price'       => 3500000,
            'quantity'    => 15,
            'description' => 'Thiết kế tối giản, hiện đại, phù hợp không gian phòng khách nhỏ.',
            'image'       => 'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?w=500&q=80',
        ]);

        Product::create([
            'name'        => 'Bàn Trà Gỗ Sồi Tự Nhiên',
            'category_id' => $cat1->id,
            'price'       => 4200000,
            'quantity'    => 10,
            'description' => 'Mặt gỗ sồi nguyên khối, vân gỗ tuyệt đẹp.',
            'image'       => 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?w=500&q=80',
        ]);

        Product::create([
            'name'        => 'Ghế Sofa Da Thật Chữ L',
            'category_id' => $cat2->id,
            'price'       => 18500000,
            'quantity'    => 5,
            'description' => 'Da bò nhập khẩu Ý, êm ái, độ bền cực cao.',
            'image'       => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=500&q=80',
        ]);

        Product::create([
            'name'        => 'Sofa Nỉ Bắc Âu',
            'category_id' => $cat2->id,
            'price'       => 8900000,
            'quantity'    => 8,
            'description' => 'Phong cách Scandinavian tinh tế, ấm cúng.',
            'image'       => 'https://images.unsplash.com/photo-1550254478-ead40cc54513?w=500&q=80',
        ]);

        Product::create([
            'name'        => 'Bàn Giám Đốc Gỗ Óc Chó',
            'category_id' => $cat3->id,
            'price'       => 12000000,
            'quantity'    => 3,
            'description' => 'Khẳng định đẳng cấp không gian làm việc.',
            'image'       => 'https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=500&q=80',
        ]);

        Product::create([
            'name'        => 'Bàn Làm Việc Chữ Z',
            'category_id' => $cat3->id,
            'price'       => 1250000,
            'quantity'    => 20,
            'description' => 'Khung sắt tĩnh điện chắc chắn, mặt gỗ công nghiệp.',
            'image'       => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=500&q=80',
        ]);
    }
}
