<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('code')->unique();                 // contoh: TG-261218-AB12C
            $table->unsignedBigInteger('total');
            $table->string('status')->default('pending');     // pending | paid | cancelled
            $table->string('payment_method');                 // bank_transfer | ewallet
            $table->string('payment_reference')->nullable();  // nomor VA / kode QR
            $table->string('recipient_name');
            $table->string('phone');
            $table->text('address');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');                   // snapshot, tetap ada walau produk dihapus
            $table->string('image')->nullable();
            $table->unsignedBigInteger('price');              // harga saat dibeli
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
