<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id',
        'variant_id',
        'image_path',
        'type',
        'alt_text',
        'sort_order',
    ];

    /**
     * Get the product that owns the image.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the variant that owns the image.
     */
    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }
}
