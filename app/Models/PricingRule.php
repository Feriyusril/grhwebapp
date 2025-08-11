<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingRule extends Model
{
    protected $fillable = [
        'name',
        'tarif_cm2',
        'process_fee',
        'xl_surcharge',
        'rush_fee',
        'metallic_fee',
        'glow_fee',
        'is_active',
    ];

    protected $casts = [
        'tarif_cm2' => 'decimal:4',
        'process_fee' => 'decimal:2',
        'xl_surcharge' => 'decimal:2',
        'rush_fee' => 'decimal:2',
        'metallic_fee' => 'decimal:2',
        'glow_fee' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
