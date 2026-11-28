<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\UserNotification;
use App\Models\AuditLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TrackingService
{
    /**
     * Allowed state transitions
     */
    protected const ALLOWED_TRANSITIONS = [
        'CREATED'    => ['BOOKED', 'CANCELLED'],
        'BOOKED'     => ['PICKED_UP', 'CANCELLED'],
        'PICKED_UP'  => ['IN_TRANSIT'],
        'IN_TRANSIT' => ['DELIVERED'],
        'DELIVERED'  => [], // Terminal state
        'CANCELLED'  => [], // Terminal state
    ];

    /**
     * Record a new tracking event with transaction and row lock.
     * Enforces valid state machine, historical timestamp order, and append-only log.
     */
    public function recordEvent(Shipment $shipment, array $data, ?User $actor = null): TrackingEvent
    {
        return DB::transaction(function () use ($shipment, $data, $actor) {
            /** @var Shipment $lockedShipment */
            $lockedShipment = Shipment::lockForUpdate()->findOrFail($shipment->id);

            $recordedAt = Carbon::parse($data['recorded_at'] ?? now());

            // 1. Validation: Reject event timestamp earlier than the latest event recorded
            $latestEvent = $lockedShipment->trackingEvents()->orderBy('recorded_at', 'desc')->first();
            if ($latestEvent && $recordedAt->lt(Carbon::parse($latestEvent->recorded_at))) {
                throw new InvalidArgumentException(
                    "Event timestamp [{$recordedAt->toDateTimeString()}] cannot be earlier than previous event [{$latestEvent->recorded_at}]."
                );
            }

            $currentStatus = $lockedShipment->status;
            $newStatus = $data['status_at_time'] ?? $currentStatus;

            // 2. Validate status transition if status is changing
            if ($newStatus !== $currentStatus) {
                $allowed = self::ALLOWED_TRANSITIONS[$currentStatus] ?? [];
                if (!in_array($newStatus, $allowed, true)) {
                    throw new InvalidArgumentException(
                        "Invalid status transition from [{$currentStatus}] to [{$newStatus}]."
                    );
                }

                // Update shipment status directly (guarded from mass-assignment)
                $oldValues = ['status' => $lockedShipment->status, 'actual_arrival' => $lockedShipment->actual_arrival];
                $lockedShipment->status = $newStatus;

                if ($newStatus === 'DELIVERED') {
                    $lockedShipment->actual_arrival = $recordedAt;
                }

                $lockedShipment->save();

                // Audit log for status change
                AuditLog::create([
                    'user_id' => $actor?->id,
                    'action' => 'SHIPMENT_STATUS_CHANGE',
                    'entity_type' => Shipment::class,
                    'entity_id' => $lockedShipment->id,
                    'old_values' => $oldValues,
                    'new_values' => ['status' => $lockedShipment->status, 'actual_arrival' => $lockedShipment->actual_arrival],
                    'ip_address' => request()->ip(),
                ]);
            }

            // 3. Create append-only tracking event
            $event = TrackingEvent::create([
                'shipment_id' => $lockedShipment->id,
                'kind' => $data['kind'] ?? 'NORMAL',
                'status_at_time' => $newStatus,
                'location_name' => $data['location_name'] ?? 'In Transit',
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'milestone_percentage' => $data['milestone_percentage'] ?? null,
                'description' => $data['description'] ?? 'Status updated.',
                'recorded_at' => $recordedAt,
            ]);

            // 4. Send notifications to customer & handler
            $this->dispatchNotifications($lockedShipment, $event);

            return $event;
        });
    }

    protected function dispatchNotifications(Shipment $shipment, TrackingEvent $event): void
    {
        $usersToNotify = array_filter([$shipment->customer_id, $shipment->handler_id]);

        $title = "Update: Shipment {$shipment->reference}";
        $message = "Status: {$event->status_at_time} at {$event->location_name}. {$event->description}";
        $type = $event->kind === 'EXCEPTION' ? 'EXCEPTION' : 'STATUS_CHANGE';

        if ($event->milestone_percentage) {
            $type = 'MILESTONE';
            $message = "Voyage Milestone {$event->milestone_percentage}% reached at {$event->location_name}.";
        }

        foreach (array_unique($usersToNotify) as $userId) {
            UserNotification::create([
                'user_id' => $userId,
                'shipment_id' => $shipment->id,
                'title' => $title,
                'message' => $message,
                'type' => $type,
                'is_read' => false,
            ]);
        }
    }
}
