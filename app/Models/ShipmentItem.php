<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipmentItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'shipment_id',
        'description',
        'hs_code',
        'quantity',
        'unit',
        'unit_value',
        'total_value',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_value' => 'float',
        'total_value' => 'float',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
