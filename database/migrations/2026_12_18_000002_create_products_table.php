<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price');          // dalam Rupiah, contoh 2250000
            $table->unsignedInteger('stock')->default(100);
            $table->string('image');                       // contoh: img/adizero.jpg
            $table->string('image_alt')->nullable();
            $table->string('image_class')->nullable();     // contoh: img-low
            $table->text('image_remote')->nullable();      // link cadangan bila file lokal belum ada
            $table->boolean('lazy_load')->default(false);
            $table->unsignedTinyInteger('featured_order')->nullable(); // tampil di "Latest Products" (Home)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
