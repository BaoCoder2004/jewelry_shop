<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders', 'payment_method'))     $t->string('payment_method')->nullable();
            if (!Schema::hasColumn('orders', 'payment_status'))     $t->string('payment_status')->default('unpaid');
            if (!Schema::hasColumn('orders', 'paid_amount'))        $t->unsignedBigInteger('paid_amount')->nullable();
            if (!Schema::hasColumn('orders', 'vnp_transaction_no')) $t->string('vnp_transaction_no')->nullable();
            if (!Schema::hasColumn('orders', 'vnp_bank_code'))      $t->string('vnp_bank_code')->nullable();
            if (!Schema::hasColumn('orders', 'paid_at'))            $t->timestamp('paid_at')->nullable();
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['payment_method','payment_status','paid_amount','vnp_transaction_no','vnp_bank_code','paid_at']);
        });
    }
};