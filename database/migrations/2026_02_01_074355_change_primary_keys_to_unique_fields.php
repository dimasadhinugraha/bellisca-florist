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
        // Drop tables in reverse order of dependencies
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('orders');

        // Recreate admins table with username as primary key
        Schema::create('admins', function (Blueprint $table) {
            $table->string('username')->primary();
            $table->string('password');
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->rememberToken();
            $table->timestamps();
        });

        // Recreate kategori table with nama_kategori as primary key
        Schema::create('kategori', function (Blueprint $table) {
            $table->string('nama_kategori')->primary();
            $table->timestamps();
        });

        // Recreate produk table with nama_produk as primary key
        Schema::create('produk', function (Blueprint $table) {
            $table->string('nama_produk')->primary();
            $table->string('kategori_nama');
            $table->foreign('kategori_nama')->references('nama_kategori')->on('kategori')->onDelete('cascade');
            $table->decimal('harga', 10, 2);
            $table->text('deskripsi');
            $table->string('foto');
            $table->timestamps();
        });

        // Recreate orders table with order_id as primary key
        Schema::create('orders', function (Blueprint $table) {
            $table->string('order_id')->primary();
            $table->string('transaction_id')->nullable();
            $table->string('payment_type')->nullable();
            $table->decimal('gross_amount', 12, 2);
            $table->string('transaction_status');
            $table->string('order_status')->default('pending');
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

            // Shipping information
            $table->string('courier')->nullable();
            $table->string('tracking_number')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop tables in reverse order of dependencies
        Schema::dropIfExists('produk');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('admins');
        Schema::dropIfExists('orders');
    }
};
