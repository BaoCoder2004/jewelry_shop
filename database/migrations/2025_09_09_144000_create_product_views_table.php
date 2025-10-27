<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('product_views', function (Blueprint $t) {
            $t->id();

            // Cột cần thiết
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('session_id')->nullable();

            $t->timestamps();

            // Index gợi ý
            $t->index(['user_id','created_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('product_views');
    }
};
