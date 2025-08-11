<?php

namespace App\Services;

use App\Models\PricingRule;
use App\Models\Variant;
use App\Models\Design;
use App\Models\Coupon;

class PricingService
{
    /**
     * Calculate total price for a cart item with design.
     */
    public function calculateItemPrice(Variant $variant, ?Design $design = null, array $options = []): array
    {
        $pricingRule = PricingRule::where('is_active', true)->first();
        
        if (!$pricingRule) {
            throw new \Exception('No active pricing rule found');
        }

        $breakdown = [
            'base_price' => $variant->base_price,
            'print_cost' => 0,
            'process_fee' => 0,
            'size_surcharge' => 0,
            'options_fee' => 0,
            'subtotal' => $variant->base_price,
        ];

        // Add design print cost if design exists
        if ($design) {
            $breakdown['print_cost'] = $design->area_cm2 * $pricingRule->tarif_cm2;
            $breakdown['process_fee'] = $pricingRule->process_fee;
        }

        // Add size surcharge for XL and above
        if (in_array($variant->size, ['XL', '2XL', '3XL'])) {
            $breakdown['size_surcharge'] = $pricingRule->xl_surcharge;
        }

        // Add options fees
        if (isset($options['rush']) && $options['rush']) {
            $breakdown['options_fee'] += $pricingRule->rush_fee;
        }

        if (isset($options['metallic']) && $options['metallic']) {
            $breakdown['options_fee'] += $pricingRule->metallic_fee;
        }

        if (isset($options['glow']) && $options['glow']) {
            $breakdown['options_fee'] += $pricingRule->glow_fee;
        }

        // Calculate subtotal
        $breakdown['subtotal'] = $breakdown['base_price'] + 
                                $breakdown['print_cost'] + 
                                $breakdown['process_fee'] + 
                                $breakdown['size_surcharge'] + 
                                $breakdown['options_fee'];

        return $breakdown;
    }

    /**
     * Calculate total cart price with coupon discount.
     */
    public function calculateCartTotal(array $items, ?Coupon $coupon = null): array
    {
        $subtotal = 0;
        $itemsBreakdown = [];

        foreach ($items as $item) {
            $itemPrice = $this->calculateItemPrice(
                $item['variant'], 
                $item['design'] ?? null, 
                $item['options'] ?? []
            );
            
            $itemTotal = $itemPrice['subtotal'] * $item['quantity'];
            $subtotal += $itemTotal;
            
            $itemsBreakdown[] = array_merge($itemPrice, [
                'quantity' => $item['quantity'],
                'total' => $itemTotal
            ]);
        }

        $discount = 0;
        $discountInfo = null;

        if ($coupon && $this->isCouponValid($coupon, $subtotal)) {
            $discountInfo = $this->calculateDiscount($coupon, $subtotal);
            $discount = $discountInfo['amount'];
        }

        $total = $subtotal - $discount;

        return [
            'items' => $itemsBreakdown,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'discount_info' => $discountInfo,
            'total' => $total,
        ];
    }

    /**
     * Check if coupon is valid.
     */
    public function isCouponValid(Coupon $coupon, float $orderTotal): bool
    {
        if (!$coupon->is_active) {
            return false;
        }

        if ($coupon->starts_at && now()->lt($coupon->starts_at)) {
            return false;
        }

        if ($coupon->expires_at && now()->gt($coupon->expires_at)) {
            return false;
        }

        if ($coupon->minimum_order > $orderTotal) {
            return false;
        }

        if ($coupon->usage_limit && $coupon->used_count >= $coupon->usage_limit) {
            return false;
        }

        return true;
    }

    /**
     * Calculate discount amount from coupon.
     */
    public function calculateDiscount(Coupon $coupon, float $subtotal): array
    {
        $amount = 0;

        if ($coupon->type === 'fixed') {
            $amount = min($coupon->value, $subtotal);
        } else { // percent
            $amount = ($subtotal * $coupon->value) / 100;
        }

        return [
            'type' => $coupon->type,
            'value' => $coupon->value,
            'amount' => $amount,
            'code' => $coupon->code,
            'name' => $coupon->name,
        ];
    }

    /**
     * Get current active pricing rule.
     */
    public function getActivePricingRule(): ?PricingRule
    {
        return PricingRule::where('is_active', true)->first();
    }
}
