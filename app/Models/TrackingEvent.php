<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingEvent extends Model
{
    use HasFactory;

    // Strictly append-only: no updated_at
    public $timestamps = false;

    protected $fillable = [
        'shipment_id',
        'kind',
        'status_at_time',
        'location_name',
        'latitude',
        'longitude',
        'milestone_percentage',
        'description',
        'recorded_at',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'milestone_percentage' => 'integer',
        'recorded_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }
}
