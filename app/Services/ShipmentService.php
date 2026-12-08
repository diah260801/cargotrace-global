<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\TrackingEvent;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use DomainException;

class ShipmentService
{
    /**
     * Create a new shipment with reference generation and items
     */
    public function createShipment(array $data, User $actor): Shipment
    {
        return DB::transaction(function () use ($data, $actor) {
            $reference = $data['reference'] ?? $this->generateReference();

            $shipment = new Shipment([
                'reference' => $reference,
                'customer_id' => $data['customer_id'] ?? $actor->id,
                'order_id' => $data['order_id'] ?? null,
                'handler_id' => $data['handler_id'] ?? ($actor->isStaff() ? $actor->id : null),
                'carrier_id' => $data['carrier_id'],
                'origin_id' => $data['origin_id'],
                'destination_id' => $data['destination_id'],
                'cargo_type' => $data['cargo_type'],
                'weight_kg' => $data['weight_kg'],
                'volume_m3' => $data['volume_m3'],
                'expected_departure' => $data['expected_departure'],
                'expected_arrival' => $data['expected_arrival'],
                'manual_shift_hours' => $data['manual_shift_hours'] ?? 0,
                'share_token' => $data['share_token'] ?? Str::random(24),
            ]);

            // Set initial status (CREATED or BOOKED; never IN_TRANSIT before handover)
            $initialStatus = in_array($data['status'] ?? '', ['CREATED', 'BOOKED'], true)
                ? $data['status']
                : 'CREATED';
            $shipment->status = $initialStatus;
            $shipment->save();

            if (!empty($data['order_id'])) {
                $linkedOrder = \App\Models\Order::find($data['order_id']);
                if ($linkedOrder) {
                    $linkedOrder->update([
                        'shipment_id' => $linkedOrder->shipment_id ?? $shipment->id,
                        'status' => 'SIAP_DIKIRIM',
                        'preparation_status' => 'READY_TO_SHIP',
                    ]);
                }
            }

            // Save items if provided
            if (!empty($data['items']) && is_array($data['items'])) {
                foreach ($data['items'] as $itemData) {
                    $shipment->items()->create([
                        'description' => $itemData['description'] ?? 'Export Cargo Item',
                        'hs_code' => $itemData['hs_code'] ?? null,
                        'quantity' => $itemData['quantity'] ?? 1,
                        'unit' => $itemData['unit'] ?? 'pkg',
                        'unit_value' => $itemData['unit_value'] ?? 0,
                        'total_value' => ($itemData['quantity'] ?? 1) * ($itemData['unit_value'] ?? 0),
                    ]);
                }
            }

            // Initial tracking event
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'kind' => 'NORMAL',
                'status_at_time' => 'CREATED',
                'location_name' => $shipment->origin?->name ?? 'Origin Facility',
                'latitude' => $shipment->origin?->latitude,
                'longitude' => $shipment->origin?->longitude,
                'milestone_percentage' => 0,
                'description' => 'Shipment booking created in CargoTrace system.',
                'recorded_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'SHIPMENT_CREATED',
                'entity_type' => Shipment::class,
                'entity_id' => $shipment->id,
                'old_values' => null,
                'new_values' => $shipment->toArray(),
                'ip_address' => request()->ip(),
            ]);

            return $shipment;
        });
    }

    /**
     * Update shipment details (strictly rejects terminal shipments)
     */
    public function updateShipment(Shipment $shipment, array $data, User $actor): Shipment
    {
        if ($shipment->isTerminal()) {
            throw new DomainException("Terminal shipment [{$shipment->reference}] in status {$shipment->status} cannot be modified.");
        }

        $oldValues = $shipment->toArray();

        // Status & actual_arrival cannot be mass-updated here (guarded in $fillable)
        $shipment->update($data);

        AuditLog::create([
            'user_id' => $actor->id,
            'action' => 'SHIPMENT_UPDATED',
            'entity_type' => Shipment::class,
            'entity_id' => $shipment->id,
            'old_values' => $oldValues,
            'new_values' => $shipment->fresh()->toArray(),
            'ip_address' => request()->ip(),
        ]);

        return $shipment;
    }

    /**
     * Delete shipment (only CREATED, BOOKED, or CANCELLED allowed)
     */
    public function deleteShipment(Shipment $shipment, User $actor): bool
    {
        if (!$shipment->canBeDeleted()) {
            throw new DomainException("Cannot delete shipment [{$shipment->reference}] in state {$shipment->status}. Only CREATED, BOOKED, or CANCELLED shipments can be removed.");
        }

        AuditLog::create([
            'user_id' => $actor->id,
            'action' => 'SHIPMENT_DELETED',
            'entity_type' => Shipment::class,
            'entity_id' => $shipment->id,
            'old_values' => $shipment->toArray(),
            'new_values' => null,
            'ip_address' => request()->ip(),
        ]);

        return (bool) $shipment->delete();
    }

    /**
     * Generate 32-character secure random share token for public tracking
     */
    public function generateShareToken(Shipment $shipment, User $actor): string
    {
        $token = Str::random(32);
        $old = $shipment->share_token;

        $shipment->share_token = $token;
        $shipment->save();

        AuditLog::create([
            'user_id' => $actor->id,
            'action' => 'SHARE_TOKEN_GENERATED',
            'entity_type' => Shipment::class,
            'entity_id' => $shipment->id,
            'old_values' => ['share_token' => $old],
            'new_values' => ['share_token' => $token],
            'ip_address' => request()->ip(),
        ]);

        return $token;
    }

    /**
     * Revoke public share token
     */
    public function revokeShareToken(Shipment $shipment, User $actor): void
    {
        $old = $shipment->share_token;
        $shipment->share_token = null;
        $shipment->save();

        AuditLog::create([
            'user_id' => $actor->id,
            'action' => 'SHARE_TOKEN_REVOKED',
            'entity_type' => Shipment::class,
            'entity_id' => $shipment->id,
            'old_values' => ['share_token' => $old],
            'new_values' => ['share_token' => null],
            'ip_address' => request()->ip(),
        ]);
    }

    /**
     * Generate format CT-YYMM-NNNN
     */
    public function generateReference(): string
    {
        $prefix = 'CT-' . date('ym') . '-';
        $latest = Shipment::where('reference', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($latest) {
            $lastNumber = (int) substr($latest->reference, -4);
            $next = str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);
        } else {
            $next = '0001';
        }

        return $prefix . $next;
    }
}
