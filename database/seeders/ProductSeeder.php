<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();

        $products = [
            [
                'name' => 'Nhẫn vàng 18K đính Moissanite 6ly8',
                'description' => 'Nhẫn vàng 18K đính đá chủ Moissanite, vi đính CZ lấp lánh, phù hợp dự tiệc.',
                'price' => 5900000,
                'quantity' => 10,
                'features' => 'Vàng 18K, Moissanite 6.8mm, size 16, xi Rhodium',
            ],
            [
                'name' => 'Dây chuyền bạc S925 mặt trái tim CZ',
                'description' => 'Dây chuyền bạc chuẩn S925, mặt trái tim đính đá CZ sáng, phong cách tối giản.',
                'price' => 450000,
                'quantity' => 60,
                'features' => 'Bạc S925, xi bạch kim, chiều dài 45cm, mặt CZ 5mm',
            ],
            [
                'name' => 'Bông tai vàng 24K bi trơn',
                'description' => 'Bông tai vàng 24K thiết kế bi trơn cổ điển, dễ phối đồ hàng ngày.',
                'price' => 3200000,
                'quantity' => 15,
                'features' => 'Vàng 24K, bi 6mm, khóa bướm, chống dị ứng',
            ],
            [
                'name' => 'Lắc tay vàng 18K Ý mắt xích',
                'description' => 'Lắc tay vàng 18K nhập Ý, mắt xích sang trọng, đeo chắc tay.',
                'price' => 7800000,
                'quantity' => 8,
                'features' => 'Vàng 18K, bản 3mm, dài 18cm, chốt an toàn',
            ],
            [
                'name' => 'Vòng đá mã não đỏ charm bạc',
                'description' => 'Vòng tay đá phong thủy mã não đỏ mang lại năng lượng tích cực.',
                'price' => 320000,
                'quantity' => 40,
                'features' => 'Hạt 8mm, charm bạc S925, dây co giãn, unisex',
            ],
            [
                'name' => 'Charm vương miện bạc S925',
                'description' => 'Charm hình vương miện dành cho lắc Pandora, chi tiết tinh xảo.',
                'price' => 650000,
                'quantity' => 25,
                'features' => 'Bạc S925, mạ Rhodium, hợp mọi kiểu vòng Pandora',
            ],
            [
                'name' => 'Mặt dây chuyền tỳ hưu ngọc bích',
                'description' => 'Mặt dây tỳ hưu ngọc bích mang ý nghĩa tài lộc và bình an.',
                'price' => 1200000,
                'quantity' => 20,
                'features' => 'Ngọc bích thiên nhiên, tặng kèm dây da, khoen bạc',
            ],
            [
                'name' => 'Nhẫn bạc S925 khắc tên cặp đôi',
                'description' => 'Nhẫn đôi bạc S925 cho phép khắc laser tên miễn phí.',
                'price' => 380000,
                'quantity' => 50,
                'features' => 'Bạc S925, khắc tên, size 10–20, xi bạch kim',
            ],
            [
                'name' => 'Bông tai ngọc trai Akoya 7–7.5mm',
                'description' => 'Bông tai ngọc trai Akoya ánh hồng tự nhiên, thanh lịch.',
                'price' => 2900000,
                'quantity' => 12,
                'features' => 'Ngọc trai Akoya, chốt bạc S925, đường kính 7–7.5mm',
            ],
            [
                'name' => 'Dây chuyền vàng trắng 14K đá Sapphire',
                'description' => 'Dây chuyền vàng trắng 14K đính viên Sapphire thiên nhiên nổi bật.',
                'price' => 9500000,
                'quantity' => 6,
                'features' => 'Vàng trắng 14K, Sapphire 4x6mm, vi đính CZ, dài 45cm',
            ],
        ];

        foreach ($products as $index => $product) {
            $categoryId = $categories[$index % $categories->count()]->id;

            Product::create([
                'category_id' => $categoryId,
                'name' => $product['name'],
                'description' => $product['description'],
                'price' => $product['price'],
                'quantity' => $product['quantity'],
                'features' => $product['features'],
            ]);
        }
    }
}
