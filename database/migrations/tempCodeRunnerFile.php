<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void {
    Schema::table('orders', function (Blueprint $t) {
        $t->string('payment_method')->nullable();
        $t->string('payment_status')->default('unpaid');
        $t->unsignedBigInteger('paid_amount')->nullable();
        $t->string('vnp_transaction_no')->nullable();
        $t->string('vnp_bank_code')->nullable();
        $t->timestamp('paid_at')->nullable();
    });
}
public function down(): void {
    Schema::table('orders', function (Blueprint $t) {
        $t->dropColumn(['payment_method','payment_status','paid_amount','vnp_transaction_no','vnp_bank_code','paid_at']);
    });
}

};