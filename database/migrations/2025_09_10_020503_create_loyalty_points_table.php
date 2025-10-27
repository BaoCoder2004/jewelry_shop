<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('loyalty_points', function (Blueprint $table) {
            $table->id();
            // Khóa ngoại tham chiếu users.id, xóa cascade
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();
            // Số điểm (+ earn, - spend)
            $table->integer('delta');
            // Lý do thay đổi điểm
            $table->string('reason')->nullable();
            // created_at, updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loyalty_points');
    }
};
