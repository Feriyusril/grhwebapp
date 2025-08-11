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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('courier'); // JNE, TIKI, POS, dll
            $table->string('service'); // REG, YES, ONS, dll
            $table->string('tracking_number')->nullable();
            $table->decimal('cost', 10, 2);
            $table->integer('estimated_days')->nullable();
            $table->enum('status', ['pending', 'picked_up', 'in_transit', 'delivered'])->default('pending');
            $table->json('tracking_history')->nullable();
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
        Schema::dropIfExists('shipments');
    }
};
