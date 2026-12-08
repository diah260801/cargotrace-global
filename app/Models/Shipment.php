<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    /**
     * Strict mass-assignment protection:
     * 'status' and 'actual_arrival' are intentionally excluded.
     * They can ONLY be updated via TrackingService or internal business logic.
     */
    protected $fillable = [
        'reference',
        'customer_id',
        'order_id',
        'handler_id',
        'carrier_id',
        'origin_id',
        'destination_id',
        'cargo_type',
        'weight_kg',
        'volume_m3',
        'expected_departure',
        'expected_arrival',
        'manual_shift_hours',
        'share_token',
    ];

    protected $casts = [
        'expected_departure' => 'datetime',
        'expected_arrival' => 'datetime',
        'actual_arrival' => 'datetime',
        'manual_shift_hours' => 'integer',
        'weight_kg' => 'float',
        'volume_m3' => 'float',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handler_id');
    }

    public function carrier()
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin()
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    public function destination()
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents()
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('recorded_at', 'desc');
    }

    public function chronologicalTrackingEvents()
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('recorded_at', 'asc');
    }

    public function exceptions()
    {
        return $this->hasMany(ShipmentException::class)->latest();
    }

    public function activeExceptions()
    {
        return $this->hasMany(ShipmentException::class)->whereIn('status', ['OPEN', 'INVESTIGATING']);
    }

    public function notifications()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, ['DELIVERED', 'CANCELLED'], true);
    }

    public function canBeDeleted(): bool
    {
        return in_array($this->status, ['CREATED', 'BOOKED', 'CANCELLED'], true);
    }
}
