<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'sale_price',
        'stock_quantity', 'sku', 'category_id', 'brand_id',
        'specifications', 'images', 'is_featured', 'is_active'
    ];
    
    protected $casts = [
        'specifications' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
    ];
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }
    
    public function getFinalPriceAttribute(): float
    {
        return $this->sale_price ?? $this->price;
    }
    
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    
    public function isInStock(): bool
    {
        return $this->stock_quantity > 0;
    }
}