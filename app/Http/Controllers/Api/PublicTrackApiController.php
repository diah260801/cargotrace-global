<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\EtaService;
use Illuminate\Http\Request;

class PublicTrackApiController extends Controller
{
    public function __construct(protected EtaService $etaService) {}

    /**
     * Public tracking by secret share token
     * Throttled 60 requests per minute
     */
    public function showByToken(string $token)
    {
        // Guard against too short or invalid tokens
        if (strlen($token) < 16) {
            return response()->json(['status' => 'error', 'message' => 'Invalid tracking token format.'], 404);
        }

        $shipment = Shipment::where('share_token', $token)
            ->with(['origin', 'destination', 'carrier'])
            ->first();

        if (!$shipment) {
            return response()->json(['status' => 'error', 'message' => 'Tracking information not found or link has expired.'], 404);
        }

        return response()->json($this->formatPublicPayload($shipment));
    }

    /**
     * Public tracking by reference number (CT-YYMM-NNNN)
     */
    public function showByReference(string $reference)
    {
        $shipment = Shipment::where('reference', $reference)
            ->with(['origin', 'destination', 'carrier'])
            ->first();

        if (!$shipment) {
            return response()->json(['status' => 'error', 'message' => 'No export shipment found for this reference.'], 404);
        }

        return response()->json($this->formatPublicPayload($shipment));
    }

    /**
     * Strictly sanitize payload to prevent data leakage (No customer PII, No weights, No values)
     */
    protected function formatPublicPayload(Shipment $shipment): array
    {
        $eta = $this->etaService->evaluateShipment($shipment);

        // Filter to ONLY NORMAL tracking events
        $normalEvents = $shipment->trackingEvents()
            ->where('kind', 'NORMAL')
            ->orderBy('recorded_at', 'desc')
            ->get(['id', 'status_at_time', 'location_name', 'milestone_percentage', 'description', 'recorded_at']);

        return [
            'reference' => $shipment->reference,
            'status' => $shipment->status,
            'transport_mode' => $shipment->carrier?->mode ?? 'SEA',
            'carrier_name' => $shipment->carrier?->name ?? 'International Carrier',
            'origin' => [
                'name' => $shipment->origin?->name,
                'city' => $shipment->origin?->city,
                'country' => $shipment->origin?->country_name,
                'country_code' => $shipment->origin?->country_code,
            ],
            'destination' => [
                'name' => $shipment->destination?->name,
                'city' => $shipment->destination?->city,
                'country' => $shipment->destination?->country_name,
                'country_code' => $shipment->destination?->country_code,
            ],
            'expected_departure' => $shipment->expected_departure?->toIso8601String(),
            'estimated_arrival' => $eta['estimated_arrival'],
            'is_delayed' => $eta['is_delayed'],
            'delay_severity' => $eta['severity'],
            'events' => $normalEvents,
            'data_protection_notice' => 'Sensitive commercial information (consignee, weight, item cargo value) is redacted for privacy.',
        ];
    }
}
