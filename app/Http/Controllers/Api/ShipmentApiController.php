<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecordTrackingRequest;
use App\Http\Requests\StoreShipmentRequest;
use App\Http\Requests\UpdateShipmentRequest;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Services\EtaService;
use App\Services\ExceptionService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ShipmentApiController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected TrackingService $trackingService,
        protected EtaService $etaService,
        protected ExceptionService $exceptionService
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'customer']);

        // Customer policy scope: only view own shipments
        if ($user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('carrier_id')) {
            $query->where('carrier_id', $request->query('carrier_id'));
        }

        if ($request->filled('search')) {
            $s = $request->query('search');
            $query->where(function ($q) use ($s) {
                $q->where('reference', 'like', "%{$s}%")
                  ->orWhere('cargo_type', 'like', "%{$s}%");
            });
        }

        $shipments = $query->latest()->paginate(10);

        // Append calculated ETA and severity to each
        $shipments->getCollection()->transform(function ($item) {
            $item->eta_analysis = $this->etaService->evaluateShipment($item);
            return $item;
        });

        return response()->json($shipments);
    }

    public function store(StoreShipmentRequest $request)
    {
        Gate::authorize('create', Shipment::class);

        $shipment = $this->shipmentService->createShipment($request->validated(), $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment booked successfully',
            'shipment' => $shipment->load(['origin', 'destination', 'carrier', 'items', 'trackingEvents']),
        ], 201);
    }

    public function show(Request $request, Shipment $shipment)
    {
        Gate::authorize('view', $shipment);

        $shipment->load([
            'origin',
            'destination',
            'carrier',
            'customer',
            'handler',
            'items',
            'trackingEvents',
            'exceptions',
        ]);

        $eta = $this->etaService->evaluateShipment($shipment);

        return response()->json([
            'shipment' => $shipment,
            'eta_analysis' => $eta,
        ]);
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment)
    {
        Gate::authorize('update', $shipment);

        $updated = $this->shipmentService->updateShipment($shipment, $request->validated(), $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment updated successfully',
            'shipment' => $updated,
        ]);
    }

    public function destroy(Request $request, Shipment $shipment)
    {
        Gate::authorize('delete', $shipment);

        $this->shipmentService->deleteShipment($shipment, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment deleted successfully',
        ]);
    }

    public function listTracking(Shipment $shipment)
    {
        Gate::authorize('view', $shipment);

        return response()->json([
            'shipment_id' => $shipment->id,
            'reference' => $shipment->reference,
            'events' => $shipment->trackingEvents()->orderBy('recorded_at', 'asc')->get(),
        ]);
    }

    public function recordTracking(RecordTrackingRequest $request, Shipment $shipment)
    {
        Gate::authorize('recordTracking', $shipment);

        $event = $this->trackingService->recordEvent($shipment, $request->validated(), $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Tracking event recorded successfully',
            'event' => $event,
            'current_shipment_status' => $shipment->fresh()->status,
        ], 201);
    }

    public function listExceptions(Shipment $shipment)
    {
        Gate::authorize('view', $shipment);

        return response()->json([
            'shipment_id' => $shipment->id,
            'reference' => $shipment->reference,
            'exceptions' => $shipment->exceptions()->latest()->get(),
        ]);
    }

    public function raiseException(Request $request, Shipment $shipment)
    {
        Gate::authorize('manageExceptions', $shipment);

        $validated = $request->validate([
            'type' => 'required|string',
            'severity' => 'required|string|in:LOW,MEDIUM,HIGH',
            'delay_hours' => 'required|integer|min:0',
            'status' => 'nullable|string|in:OPEN,INVESTIGATING',
            'description' => 'required|string|max:500',
            'location_name' => 'nullable|string|max:150',
        ]);

        $exception = $this->exceptionService->raiseException($shipment, $validated, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment exception raised and logged',
            'exception' => $exception,
        ], 201);
    }

    public function updateException(Request $request, ShipmentException $exception)
    {
        Gate::authorize('manageExceptions', $exception->shipment);

        $validated = $request->validate([
            'status' => 'required|string|in:OPEN,INVESTIGATING,RESOLVED',
            'severity' => 'nullable|string|in:LOW,MEDIUM,HIGH',
            'description' => 'nullable|string|max:500',
        ]);

        $exception->update([
            'status' => $validated['status'],
            'severity' => $validated['severity'] ?? $exception->severity,
            'description' => $validated['description'] ?? $exception->description,
            'resolved_at' => $validated['status'] === 'RESOLVED' ? now() : null,
        ]);

        return response()->json([
            'status' => 'success',
            'exception' => $exception->fresh(),
        ]);
    }

    public function resolveException(Request $request, ShipmentException $exception)
    {
        Gate::authorize('manageExceptions', $exception->shipment);

        $resolved = $this->exceptionService->resolveException($exception, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Shipment exception resolved',
            'exception' => $resolved,
        ]);
    }

    public function shareToken(Request $request, Shipment $shipment)
    {
        Gate::authorize('share', $shipment);

        $token = $this->shipmentService->generateShareToken($shipment, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Public share token created',
            'share_token' => $token,
            'public_url' => url("/track/{$token}"),
        ]);
    }

    public function revokeToken(Request $request, Shipment $shipment)
    {
        Gate::authorize('share', $shipment);

        $this->shipmentService->revokeShareToken($shipment, $request->user());

        return response()->json([
            'status' => 'success',
            'message' => 'Public share token revoked successfully',
        ]);
    }
}
