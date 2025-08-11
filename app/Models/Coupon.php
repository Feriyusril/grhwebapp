<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'value',
        'minimum_order',
        'usage_limit',
        'used_count',
        'is_active',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'minimum_order' => 'decimal:2',
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the users who have used this coupon.
     */
    public function users()
    {
        return $this->belongsToMany(User::class, 'coupon_user')
                    ->withPivot('order_id')
                    ->withTimestamps();
    }

    /**
     * Scope a query to only include active coupons.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope a query to only include valid coupons.
     */
    public function scopeValid(Builder $query): void
    {
        $query->where('is_active', true)
              ->where(function ($q) {
                  $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
              })
              ->where(function ($q) {
                  $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
              });
    }

    /**
     * Check if coupon has usage limit.
     */
    public function hasUsageLimit(): bool
    {
        return $this->usage_limit !== null;
    }

    /**
     * Check if coupon usage limit is reached.
     */
    public function isUsageLimitReached(): bool
    {
        return $this->hasUsageLimit() && $this->used_count >= $this->usage_limit;
    }

    /**
     * Increment usage count.
     */
    public function incrementUsage(): void
    {
        $this->increment('used_count');
    }
}
