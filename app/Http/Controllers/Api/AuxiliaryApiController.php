<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\NewsItem;
use App\Models\Shipment;
use App\Services\CarbonFootprintService;
use App\Services\CountryProfileService;
use App\Services\GeocodingService;
use App\Services\MaritimeRoutingService;
use App\Services\WeatherService;
use Illuminate\Http\Request;

class AuxiliaryApiController extends Controller
{
    public function carriers()
    {
        return response()->json(Carrier::where('active', true)->get());
    }

    public function locations()
    {
        return response()->json(Location::orderBy('is_origin', 'desc')->orderBy('name')->get());
    }

    public function mapShipments(Request $request, MaritimeRoutingService $routing)
    {
        $query = Shipment::with(['origin', 'destination', 'carrier', 'exceptions', 'order'])
            ->whereHas('origin', fn ($q) => $q->whereNotNull('latitude')->whereNotNull('longitude'))
            ->whereHas('destination', fn ($q) => $q->whereNotNull('latitude')->whereNotNull('longitude'));

        if ($request->user()?->isCustomer()) {
            $query->where('customer_id', $request->user()->id);
        }

        if ($request->has('mode') && in_array(strtoupper($request->mode), ['SEA', 'AIR', 'TRUCK'], true)) {
            $query->whereHas('carrier', fn($q) => $q->where('mode', strtoupper($request->mode)));
        }
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', strtoupper($request->status));
        }

        $shipments = $query->get();
        return response()->json($routing->getShipmentsGeoJson($shipments));
    }

    public function countryProfile(string $code, CountryProfileService $profileService)
    {
        $profile = $profileService->getProfile($code);
        return response()->json($profile);
    }

    public function compareRoutes(Request $request, MaritimeRoutingService $routing)
    {
        $originCode = $request->query('origin', 'IDJKT');
        $destCode = $request->query('destination', 'NLRTM');

        $origin = Location::where('code', $originCode)->first() ?? Location::where('is_origin', true)->first();
        $destination = Location::where('code', $destCode)->first() ?? Location::where('is_origin', false)->first();

        if (!$origin || !$destination) {
            return response()->json(['error' => 'Locations not found'], 404);
        }

        return response()->json($routing->getModeComparisonRoute($origin, $destination));
    }

    public function chokepoints(MaritimeRoutingService $routing)
    {
        return response()->json($routing->getChokepoints());
    }

    public function weather(Request $request, WeatherService $weather)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
        ]);

        return response()->json($weather->getWeather((float) $request->lat, (float) $request->lon));
    }

    public function geocoding(Request $request, GeocodingService $geocoding)
    {
        $request->validate(['query' => 'required|string|min:2']);
        return response()->json($geocoding->search($request->query('query')));
    }

    public function auditLogs(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized. Admin access required.'], 403);
        }

        $logs = AuditLog::with('user:id,name,email,role')
            ->orderBy('id', 'desc')
            ->paginate(20);

        return response()->json($logs);
    }

    public function news(Request $request)
    {
        $region = $request->query('region');
        $query = NewsItem::latest('published_at');

        if ($region && in_array($region, ['id', 'intl'], true)) {
            $query->where('region', $region);
        }

        return response()->json($query->paginate(15));
    }

    public function co2Analysis(string $id, CarbonFootprintService $carbon)
    {
        $shipment = Shipment::with(['origin', 'destination', 'carrier'])->findOrFail($id);
        return response()->json($carbon->evaluateShipment($shipment));
    }
}
