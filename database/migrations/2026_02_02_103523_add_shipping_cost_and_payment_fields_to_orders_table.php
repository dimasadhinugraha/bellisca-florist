<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_cost', 10, 2)->nullable()->after('gross_amount');
            $table->text('admin_notes')->nullable()->after('order_notes');
            $table->string('payment_token', 64)->unique()->nullable()->after('tracking_token');
            $table->timestamp('confirmed_at')->nullable()->after('transaction_time');
            $table->timestamp('payment_link_sent_at')->nullable()->after('confirmed_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_cost',
                'admin_notes',
                'payment_token',
                'confirmed_at',
                'payment_link_sent_at'
            ]);
        });
    }
};
