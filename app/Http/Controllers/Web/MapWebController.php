<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\MaritimeRoutingService;
use Illuminate\Http\Request;

class MapWebController extends Controller
{
    public function __construct(
        protected MaritimeRoutingService $routingService
    ) {}

    public function index(Request $request)
    {
        $carriers = Carrier::where('active', true)->get();
        $origins = Location::where('is_origin', true)->orderBy('name')->get();
        $destinations = Location::where('is_origin', false)->orderBy('name')->get();

        // Unique destination countries
        $destinationCountries = Location::where('is_origin', false)
            ->select('country_name', 'country_code')
            ->distinct()
            ->orderBy('country_name')
            ->get();

        $query = Shipment::with(['origin', 'destination', 'carrier', 'exceptions', 'order'])
            ->whereHas('origin', fn ($q) => $q->whereNotNull('latitude')->whereNotNull('longitude'))
            ->whereHas('destination', fn ($q) => $q->whereNotNull('latitude')->whereNotNull('longitude'));

        if ($request->user()?->isCustomer()) {
            $query->where('customer_id', $request->user()->id);
        }

        $shipments = $query->get();
        $initialGeoJson = $this->routingService->getShipmentsGeoJson($shipments);
        $chokepoints = $this->routingService->getChokepoints();

        $stats = [
            'total' => $shipments->count(),
            'sea' => $shipments->where('carrier.mode', 'SEA')->count(),
            'air' => $shipments->where('carrier.mode', 'AIR')->count(),
            'truck' => $shipments->where('carrier.mode', 'TRUCK')->count(),
            'in_transit' => $shipments->where('status', 'IN_TRANSIT')->count(),
            'delivered' => $shipments->where('status', 'DELIVERED')->count(),
            'exceptions' => $shipments->filter(fn($s) => $s->exceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->isNotEmpty())->count(),
        ];

        return view('map.index', compact(
            'carriers',
            'origins',
            'destinations',
            'destinationCountries',
            'initialGeoJson',
            'chokepoints',
            'stats'
        ));
    }
}
