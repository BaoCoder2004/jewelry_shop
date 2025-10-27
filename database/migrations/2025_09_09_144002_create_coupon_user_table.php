<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupon_user', function (Blueprint $t) {
            $t->id();

            $t->foreignId('coupon_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();

            $t->timestamp('used_at')->nullable();  // Thời điểm user áp dụng
            $t->timestamps();

            $t->unique(['coupon_id', 'user_id']);  // 1 người chỉ dùng 1 mã 1 lần
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_user');
    }
};
