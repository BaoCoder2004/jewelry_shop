<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $t) {
            $t->id();

            $t->string('code')->unique();                  // Mã voucher (hiển thị nếu muốn)
            $t->string('title');                           // Tiêu đề voucher (gợi nhớ)
            $t->text('description')->nullable();           // Mô tả ngắn

            $t->enum('type', ['percent', 'fixed']);        // Loại giảm giá
            $t->unsignedInteger('value');                  // Giá trị giảm

            $t->unsignedInteger('min_order')->default(0);  // Điều kiện đơn hàng tối thiểu
            $t->unsignedInteger('max_uses')->nullable();   // Giới hạn toàn hệ thống
            $t->unsignedInteger('used')->default(0);       // Đã dùng bao nhiêu lần (toàn hệ thống)

            $t->timestamp('starts_at')->nullable();        // Bắt đầu áp dụng
            $t->timestamp('ends_at')->nullable();          // Hết hạn
            $t->boolean('active')->default(true);          // Có đang hoạt động không?

            $t->timestamps();                              // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
