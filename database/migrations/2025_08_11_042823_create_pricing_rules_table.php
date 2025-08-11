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
        Schema::create('pricing_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('tarif_cm2', 8, 4)->default(0.25); // tarif per cm²
            $table->decimal('process_fee', 10, 2)->default(8000); // biaya proses
            $table->decimal('xl_surcharge', 10, 2)->default(5000); // surcharge XL+
            $table->decimal('rush_fee', 10, 2)->default(15000); // biaya ekspres
            $table->decimal('metallic_fee', 10, 2)->default(10000); // biaya metallic
            $table->decimal('glow_fee', 10, 2)->default(12000); // biaya glow in dark
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pricing_rules');
    }
};
