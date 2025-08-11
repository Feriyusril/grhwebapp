<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Design extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'canvas_data',
        'preview_front',
        'preview_back',
        'side',
        'width_mm',
        'height_mm',
        'dpi_min',
        'area_cm2',
        'cost_print',
        'status',
        'notes',
        'is_public',
    ];

    protected $casts = [
        'canvas_data' => 'array',
        'width_mm' => 'decimal:2',
        'height_mm' => 'decimal:2',
        'area_cm2' => 'decimal:2',
        'cost_print' => 'decimal:2',
        'is_public' => 'boolean',
    ];

    /**
     * Get the user that owns the design.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cart items that use this design.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the order items that use this design.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Scope a query to only include approved designs.
     */
    public function scopeApproved(Builder $query): void
    {
        $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include public designs.
     */
    public function scopePublic(Builder $query): void
    {
        $query->where('is_public', true);
    }

    /**
     * Calculate print cost based on area and pricing rules.
     */
    public function calculatePrintCost(): float
    {
        $pricingRule = PricingRule::where('is_active', true)->first();
        
        if (!$pricingRule) {
            return 0;
        }

        return $this->area_cm2 * $pricingRule->tarif_cm2 + $pricingRule->process_fee;
    }

    /**
     * Update the print cost.
     */
    public function updatePrintCost(): void
    {
        $this->update(['cost_print' => $this->calculatePrintCost()]);
    }
}
