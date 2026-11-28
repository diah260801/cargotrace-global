<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\CarbonFootprintService;
use App\Services\EtaService;
use App\Services\MaritimeRoutingService;
use App\Services\ShipmentService;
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
        protected MaritimeRoutingService $routingService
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

        $shipments = $query->latest()->paginate(10)->withQueryString();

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

        // Realistic route waypoints
        $routeCoordinates = [];
        if ($shipment->origin && $shipment->destination) {
            $routeCoordinates = $this->routingService->getRoute(
                $shipment->origin,
                $shipment->destination,
                $shipment->carrier?->mode ?? 'SEA'
            );
        }

        return view('shipments.show', compact('shipment', 'eta', 'carbon', 'destWeather', 'originWeather', 'routeCoordinates'));
    }

    public function create()
    {
        Gate::authorize('create', Shipment::class);

        $origins = Location::where('is_origin', true)->get();
        $destinations = Location::where('is_origin', false)->get();
        $carriers = Carrier::where('active', true)->get();

        return view('shipments.create', compact('origins', 'destinations', 'carriers'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Shipment::class);

        $validated = $request->validate([
            'carrier_id' => 'required|exists:carriers,id',
            'origin_id' => 'required|exists:locations,id',
            'destination_id' => 'required|exists:locations,id|different:origin_id',
            'cargo_type' => 'required|string|max:150',
            'weight_kg' => 'required|numeric|min:1',
            'volume_m3' => 'required|numeric|min:0.1',
            'expected_departure' => 'required|date',
            'expected_arrival' => 'required|date|after_or_equal:expected_departure',
            'item_description' => 'nullable|string|max:200',
            'hs_code' => 'nullable|string|max:20',
            'quantity' => 'nullable|integer|min:1',
            'unit' => 'nullable|string|max:20',
            'unit_value' => 'nullable|numeric|min:0',
        ]);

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
        $shipment = $this->shipmentService->createShipment($validated, Auth::user());

        return redirect()->route('shipments.show', $shipment->id)
            ->with('success', "Shipment {$shipment->reference} successfully created!");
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
}
