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
        Schema::create('designs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('name')->nullable();
            $table->json('canvas_data'); // JSON dari Fabric.js
            $table->string('preview_front')->nullable(); // PNG mockup depan
            $table->string('preview_back')->nullable(); // PNG mockup belakang
            $table->enum('side', ['front', 'back', 'both'])->default('front');
            $table->decimal('width_mm', 8, 2)->default(0); // lebar design dalam mm
            $table->decimal('height_mm', 8, 2)->default(0); // tinggi design dalam mm
            $table->integer('dpi_min')->default(150); // DPI minimum
            $table->decimal('area_cm2', 8, 2)->default(0); // luas cetak dalam cm²
            $table->decimal('cost_print', 10, 2)->default(0); // biaya cetak
            $table->enum('status', ['draft', 'approved', 'rejected'])->default('draft');
            $table->text('notes')->nullable();
            $table->boolean('is_public')->default(false); // bisa dibagikan atau tidak
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('designs');
    }
};
