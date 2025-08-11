<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Coupon;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'WELCOME10',
                'name' => 'Welcome Discount 10%',
                'description' => 'Diskon 10% untuk pelanggan baru',
                'type' => 'percent',
                'value' => 10,
                'minimum_order' => 50000,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(3),
            ],
            [
                'code' => 'HEMAT25K',
                'name' => 'Hemat 25 Ribu',
                'description' => 'Potongan langsung Rp 25.000 untuk pembelian minimal Rp 150.000',
                'type' => 'fixed',
                'value' => 25000,
                'minimum_order' => 150000,
                'usage_limit' => 50,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => now(),
                'expires_at' => now()->addMonth(),
            ],
            [
                'code' => 'FLASHSALE',
                'name' => 'Flash Sale 20%',
                'description' => 'Flash sale diskon 20% terbatas!',
                'type' => 'percent',
                'value' => 20,
                'minimum_order' => 100000,
                'usage_limit' => 20,
                'used_count' => 0,
                'is_active' => true,
                'starts_at' => now(),
                'expires_at' => now()->addDays(7),
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create($coupon);
        }
    }
}
