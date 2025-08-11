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
        Schema::create('variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('sku')->unique();
            $table->string('color');
            $table->string('color_hex')->nullable(); // untuk display warna
            $table->enum('size', ['S', 'M', 'L', 'XL', '2XL', '3XL']);
            $table->decimal('base_price', 10, 2);
            $table->integer('stock')->default(0);
            $table->integer('weight')->default(200); // gram
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['product_id', 'color', 'size']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variants');
    }
};
