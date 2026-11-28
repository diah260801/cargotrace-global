<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'city',
        'country_code',
        'country_name',
        'latitude',
        'longitude',
        'timezone',
        'currency',
        'customs_duty_rate',
        'is_origin',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'customs_duty_rate' => 'float',
        'is_origin' => 'boolean',
    ];

    public function originShipments()
    {
        return $this->hasMany(Shipment::class, 'origin_id');
    }

    public function destinationShipments()
    {
        return $this->hasMany(Shipment::class, 'destination_id');
    }
}
