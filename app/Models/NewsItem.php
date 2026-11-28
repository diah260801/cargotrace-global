<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'url',
        'title',
        'image_url',
        'source',
        'region',
        'category',
        'summary',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function scopeRegion($query, ?string $region)
    {
        if ($region && in_array($region, ['id', 'intl'], true)) {
            return $query->where('region', $region);
        }
        return $query;
    }
}
