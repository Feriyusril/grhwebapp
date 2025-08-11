<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PricingRule;

class PricingRuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PricingRule::create([
            'name' => 'Default DTF Pricing',
            'tarif_cm2' => 0.25, // Rp 250 per cm²
            'process_fee' => 8000, // Rp 8.000 biaya proses
            'xl_surcharge' => 5000, // Rp 5.000 surcharge XL+
            'rush_fee' => 15000, // Rp 15.000 biaya ekspres
            'metallic_fee' => 10000, // Rp 10.000 biaya metallic
            'glow_fee' => 12000, // Rp 12.000 biaya glow in dark
            'is_active' => true,
        ]);
    }
}
