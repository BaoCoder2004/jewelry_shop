<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shop Configuration
    |--------------------------------------------------------------------------
    |
    | Cấu hình thông tin shop cho Jewelry Shop
    |
    */

    'name' => env('SHOP_NAME', 'PHAM KIM BAO'),
    'description' => env('SHOP_DESCRIPTION', 'Cửa hàng trang sức PHAM KIM BAO'),
    'address' => env('SHOP_ADDRESS', '123 Đường ABC, Quận 1, TP.HCM'),
    'phone' => env('SHOP_PHONE', '+84 28 1234 5678'),
    'email' => env('SHOP_EMAIL', 'info@jewelryshop.com'),
    'website' => env('SHOP_WEBSITE', 'https://jewelryshop.com'),
    
    // Thông tin thanh toán
    'payment' => [
        'currency' => 'VND',
        'currency_symbol' => '₫',
        'tax_rate' => 0.1, // 10%
        'shipping_fee' => 30000, // 30,000 VND
        'free_shipping_threshold' => 500000, // Miễn phí ship từ 500,000 VND
    ],
    
    // Cấu hình giao hàng
    'shipping' => [
        'default_delivery_time' => 3, // Số ngày giao hàng mặc định
        'express_delivery_time' => 1, // Giao hàng nhanh (1 ngày)
        'express_delivery_fee' => 50000, // Phí giao hàng nhanh
    ],
    
    // Cấu hình liên hệ
    'contact' => [
        'business_hours' => '8:00 - 22:00 (Thứ 2 - Chủ nhật)',
        'support_hours' => '8:00 - 18:00 (Thứ 2 - Thứ 6)',
        'emergency_phone' => '+84 90 123 4567',
    ],
];
