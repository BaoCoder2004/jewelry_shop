<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ticket_messages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('ticket_id')->constrained()->cascadeOnDelete();

            $t->foreignId('sender_user_id')->nullable()
              ->constrained('users')->nullOnDelete();

            // Nếu có bảng 'admins', dùng dòng dưới.
            // $t->foreignId('sender_admin_id')->nullable()
            //   ->constrained('admins')->nullOnDelete();

            // Mặc định an toàn (không FK) nếu chưa có bảng admins:
            $t->unsignedBigInteger('sender_admin_id')->nullable()->index();

            $t->text('body');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_messages');
    }
};
