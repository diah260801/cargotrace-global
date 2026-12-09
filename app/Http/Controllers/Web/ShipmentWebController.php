<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\User;
use App\Models\UserNotification;
use App\Services\CarbonFootprintService;
use App\Services\EtaService;
use App\Services\MaritimeRoutingService;
use App\Services\ShipmentService;
use App\Services\TrackingService;
use App\Services\WeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ShipmentWebController extends Controller
{
    public function __construct(
        protected ShipmentService $shipmentService,
        protected EtaService $etaService,
        protected WeatherService $weatherService,
        protected CarbonFootprintService $carbonService,
        protected MaritimeRoutingService $routingService,
        protected TrackingService $trackingService
    ) {}

    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'customer']);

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

        $shipments = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(10)->withQueryString();

        foreach ($shipments as $s) {
            $s->eta_analysis = $this->etaService->evaluateShipment($s);
        }

        $carriers = Carrier::where('active', true)->get();

        return view('shipments.index', compact('shipments', 'carriers'));
    }

    public function show(Shipment $shipment)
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
        $carbon = $this->carbonService->evaluateShipment($shipment);

        // Weather at destination port
        $destWeather = null;
        if ($shipment->destination) {
            $destWeather = $this->weatherService->getWeather(
                $shipment->destination->latitude,
                $shipment->destination->longitude
            );
        }

        // Weather at origin port
        $originWeather = null;
        if ($shipment->origin) {
            $originWeather = $this->weatherService->getWeather(
                $shipment->origin->latitude,
                $shipment->origin->longitude
            );
        }

        // Realistic route waypoints & availability metadata
        $routeMeta = ['coordinates' => [], 'route_available' => false, 'distance_km' => null, 'route_note' => ''];
        if ($shipment->origin && $shipment->destination) {
            $routeMeta = $this->routingService->getRouteWithMeta(
                $shipment->origin,
                $shipment->destination,
                $shipment->carrier?->mode ?? 'SEA'
            );
        }
        $routeCoordinates = $routeMeta['coordinates'];

        return view('shipments.show', compact('shipment', 'eta', 'carbon', 'destWeather', 'originWeather', 'routeCoordinates', 'routeMeta'));
    }

    public function create()
    {
        Gate::authorize('create', Shipment::class);

        $origins = Location::where('is_origin', true)->orderBy('name')->get();
        $destinations = Location::where('is_origin', false)->orderBy('name')->get();
        $carriers = Carrier::where('active', true)->orderBy('name')->get();
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $orders = Auth::user()->isStaff()
            ? Order::with('user')->whereNull('shipment_id')->latest()->take(50)->get()
            : Order::where('user_id', Auth::id())->whereNull('shipment_id')->latest()->get();

        return view('shipments.create', compact('origins', 'destinations', 'carriers', 'customers', 'orders'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Shipment::class);

        $validated = $request->validate([
            'customer_id' => 'nullable|exists:users,id',
            'order_id' => 'nullable|exists:orders,id',
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'cargo_type' => 'required|string|max:150',
            'weight_kg' => 'required|numeric|min:1',
            'volume_m3' => 'required|numeric|min:0.1',
            'expected_departure' => 'required|date',
            'expected_arrival' => 'required|date|after_or_equal:expected_departure',
            'initial_status' => 'nullable|in:CREATED,BOOKED',
            'item_description' => 'nullable|string|max:200',
            'hs_code' => 'nullable|string|max:20',
            'quantity' => 'nullable|integer|min:1',
            'unit' => 'nullable|string|max:20',
            'unit_value' => 'nullable|numeric|min:0',
        ]);

        $actor = Auth::user();
        if (! $actor->isStaff()) {
            $validated['customer_id'] = $actor->id;
        } elseif (empty($validated['customer_id']) && ! empty($validated['order_id'])) {
            $validated['customer_id'] = Order::find($validated['order_id'])?->user_id;
        }

        $validated['status'] = $validated['initial_status'] ?? 'CREATED';

        $items = [];
        if (!empty($validated['item_description'])) {
            $items[] = [
                'description' => $validated['item_description'],
                'hs_code' => $validated['hs_code'] ?? null,
                'quantity' => (int) ($validated['quantity'] ?? 1),
                'unit' => $validated['unit'] ?? 'pkg',
                'unit_value' => (float) ($validated['unit_value'] ?? 0),
            ];
        }

        $validated['items'] = $items;
        $shipment = $this->shipmentService->createShipment($validated, $actor);

        if ($shipment->customer_id) {
            UserNotification::create([
                'user_id' => $shipment->customer_id,
                'title' => "Pengiriman Baru {$shipment->reference}",
                'message' => "Data pengiriman ekspor {$shipment->reference} ({$shipment->cargo_type}) telah dibuat dan siap dipantau.",
                'type' => 'SHIPMENT_CREATED',
            ]);
        }

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Pengiriman {$shipment->reference} berhasil dibuat dan disimpan!");
    }

    public function shareToken(Shipment $shipment)
    {
        Gate::authorize('share', $shipment);

        $token = $this->shipmentService->generateShareToken($shipment, Auth::user());

        return back()->with('share_token', $token);
    }

    public function revokeToken(Shipment $shipment)
    {
        Gate::authorize('share', $shipment);

        $this->shipmentService->revokeShareToken($shipment, Auth::user());

        return back()->with('success', 'Public share token has been revoked.');
    }

    public function recordTracking(Request $request, Shipment $shipment)
    {
        Gate::authorize('update', $shipment);

        $validated = $request->validate([
            'status_at_time' => ['required', 'in:CREATED,BOOKED,PICKED_UP,IN_TRANSIT,DELIVERED,CANCELLED'],
            'location_name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'milestone_percentage' => ['nullable', 'integer', 'min:0', 'max:100'],
        ]);

        try {
            $this->trackingService->recordEvent($shipment, [
                'kind' => 'NORMAL',
                'status_at_time' => $validated['status_at_time'],
                'location_name' => $validated['location_name'],
                'description' => $validated['description'],
                'milestone_percentage' => $validated['milestone_percentage'] ?? match ($validated['status_at_time']) {
                    'CREATED' => 0,
                    'BOOKED' => 15,
                    'PICKED_UP' => 35,
                    'IN_TRANSIT' => 65,
                    'DELIVERED' => 100,
                    default => 50,
                },
                'recorded_at' => now(),
            ], Auth::user());

            $shipment->refresh();
            if ($shipment->order) {
                $orderStatusMap = [
                    'BOOKED' => 'SIAP_DIKIRIM',
                    'PICKED_UP' => 'SIAP_DIKIRIM',
                    'IN_TRANSIT' => 'DALAM_PENGIRIMAN',
                    'DELIVERED' => 'TERKIRIM',
                    'CANCELLED' => 'DIBATALKAN',
                ];
                if (isset($orderStatusMap[$shipment->status])) {
                    $shipment->order->update(['status' => $orderStatusMap[$shipment->status]]);
                }
            }
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['tracking' => $e->getMessage()]);
        }

        return back()->with('success', "Tracking event untuk {$shipment->reference} berhasil dicatat ({$shipment->status}).");
    }
}
