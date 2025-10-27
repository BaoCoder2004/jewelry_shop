<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); // khóa ngoại
        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('quantity')->default(0);
        $table->decimal('price', 10, 2);
        $table->string('features')->nullable(); // các đặc điểm khác
        $table->string('image',255)->nullable();    // đường dẫn ảnh
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('products');
}

};
