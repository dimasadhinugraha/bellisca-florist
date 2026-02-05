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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('transaction_id')->nullable();
            $table->string('payment_type')->nullable();
            $table->decimal('gross_amount', 12, 2);
            $table->string('transaction_status');
            $table->timestamp('transaction_time');
            
            // Buyer information
            $table->string('buyer_name');
            $table->string('buyer_email');
            $table->string('buyer_phone');
            
            // Recipient information
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->text('recipient_address');
            
            // Order details
            $table->json('items');
            $table->text('order_notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
