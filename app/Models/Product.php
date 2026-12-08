<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'sku',
        'description',
        'price',
        'currency',
        'stock',
        'unit',
        'moq',
        'origin_region',
        'producer_name',
        'packaging_info',
        'weight_kg',
        'dimensions_cm',
        'certification_info',
        'image_path',
        'is_active',
        'is_quote_only',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'stock' => 'integer',
            'moq' => 'integer',
            'weight_kg' => 'float',
            'is_active' => 'boolean',
            'is_quote_only' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path && str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }
        if ($this->image_path && file_exists(public_path($this->image_path))) {
            return asset($this->image_path);
        }

        return asset('assets/images/products/kopi-gayo-bubuk.svg');
    }
}
