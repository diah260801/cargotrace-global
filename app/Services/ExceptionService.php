<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\UserNotification;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ExceptionService
{
    public const VALID_TYPES = [
        'CUSTOMS_HOLD',
        'WEATHER_DELAY',
        'PORT_CONGESTION',
        'DAMAGED',
        'MISROUTED',
        'DOCUMENTATION_ISSUE',
    ];

    public const VALID_SEVERITIES = ['LOW', 'MEDIUM', 'HIGH'];

    /**
     * Raise a new shipment exception
     */
    public function raiseException(Shipment $shipment, array $data, User $actor): ShipmentException
    {
        $type = $data['type'] ?? '';
        if (!in_array($type, self::VALID_TYPES, true)) {
            throw new InvalidArgumentException("Invalid exception type [{$type}]. Allowed: " . implode(', ', self::VALID_TYPES));
        }

        $severity = $data['severity'] ?? 'MEDIUM';
        if (!in_array($severity, self::VALID_SEVERITIES, true)) {
            throw new InvalidArgumentException("Invalid severity [{$severity}]. Allowed: " . implode(', ', self::VALID_SEVERITIES));
        }

        return DB::transaction(function () use ($shipment, $data, $actor, $type, $severity) {
            $exception = ShipmentException::create([
                'shipment_id' => $shipment->id,
                'type' => $type,
                'severity' => $severity,
                'delay_hours' => (int) ($data['delay_hours'] ?? 0),
                'status' => $data['status'] ?? 'OPEN',
                'description' => $data['description'] ?? "Shipment incident encountered: {$type}",
            ]);

            // Append exception event to tracking events log
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'kind' => 'EXCEPTION',
                'status_at_time' => $shipment->status,
                'location_name' => $data['location_name'] ?? 'Exception Point',
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'milestone_percentage' => null,
                'description' => "[EXCEPTION: {$type} - {$severity}] {$exception->description}",
                'recorded_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'EXCEPTION_RAISED',
                'entity_type' => ShipmentException::class,
                'entity_id' => $exception->id,
                'old_values' => null,
                'new_values' => $exception->toArray(),
                'ip_address' => request()->ip(),
            ]);

            // Notify stakeholders
            $targets = array_unique(array_filter([$shipment->customer_id, $shipment->handler_id]));
            foreach ($targets as $uid) {
                UserNotification::create([
                    'user_id' => $uid,
                    'shipment_id' => $shipment->id,
                    'title' => "Alert: {$type} on {$shipment->reference}",
                    'message' => "Severity {$severity}. Estimated delay +{$exception->delay_hours} hrs. {$exception->description}",
                    'type' => 'EXCEPTION',
                    'is_read' => false,
                ]);
            }

            return $exception;
        });
    }

    /**
     * Resolve an existing exception
     */
    public function resolveException(ShipmentException $exception, User $actor): ShipmentException
    {
        return DB::transaction(function () use ($exception, $actor) {
            $oldValues = $exception->toArray();

            $exception->status = 'RESOLVED';
            $exception->resolved_at = now();
            $exception->save();

            $shipment = $exception->shipment;

            // Append tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'kind' => 'NORMAL',
                'status_at_time' => $shipment->status,
                'location_name' => 'Clearance Point',
                'milestone_percentage' => null,
                'description' => "[RESOLVED: {$exception->type}] Incident resolved by operator.",
                'recorded_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'EXCEPTION_RESOLVED',
                'entity_type' => ShipmentException::class,
                'entity_id' => $exception->id,
                'old_values' => $oldValues,
                'new_values' => $exception->toArray(),
                'ip_address' => request()->ip(),
            ]);

            return $exception;
        });
    }
}
