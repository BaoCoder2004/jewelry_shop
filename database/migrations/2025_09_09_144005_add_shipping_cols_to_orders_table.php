<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $t) {
            if (!Schema::hasColumn('orders','shipping_provider')) $t->string('shipping_provider')->nullable()->after('address');
            if (!Schema::hasColumn('orders','tracking_code'))    $t->string('tracking_code')->nullable()->after('shipping_provider');
            if (!Schema::hasColumn('orders','shipped_at'))       $t->timestamp('shipped_at')->nullable()->after('tracking_code');
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $t) {
            if (Schema::hasColumn('orders','shipped_at'))       $t->dropColumn('shipped_at');
            if (Schema::hasColumn('orders','tracking_code'))    $t->dropColumn('tracking_code');
            if (Schema::hasColumn('orders','shipping_provider'))$t->dropColumn('shipping_provider');
        });
    }
};
