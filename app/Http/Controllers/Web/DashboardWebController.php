<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Services\CarbonFootprintService;
use App\Services\EtaService;
use App\Services\MaritimeRoutingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardWebController extends Controller
{
    public function __construct(
        protected EtaService $etaService,
        protected CarbonFootprintService $carbonService,
        protected MaritimeRoutingService $routingService
    ) {}

    public function index()
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'customer', 'exceptions']);

        // Strict role filtering: Customer only sees their own shipments
        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $allShipments = $query->get();

        // Core KPI Statistics (Counted from real DB data)
        $totalShipments = $allShipments->count();
        $inTransitCount = $allShipments->where('status', 'IN_TRANSIT')->count();
        $deliveredCount = $allShipments->where('status', 'DELIVERED')->count();
        $pendingCount = $allShipments->whereIn('status', ['CREATED', 'BOOKED'])->count();

        // Open Exceptions (filtered by customer ownership if user is customer)
        $openExceptionsQuery = ShipmentException::with(['shipment.origin', 'shipment.destination', 'shipment.carrier'])
            ->whereIn('status', ['OPEN', 'INVESTIGATING']);
        if ($user && $user->isCustomer()) {
            $openExceptionsQuery->whereHas('shipment', fn($q) => $q->where('customer_id', $user->id));
        }
        $openExceptions = $openExceptionsQuery->latest()->get();
        $activeExceptionsCount = $openExceptions->count();

        // Carbon Footprint Analysis by Mode
        $totalCo2Kg = 0;
        $co2ByMode = ['SEA' => 0, 'AIR' => 0, 'TRUCK' => 0];
        foreach ($allShipments as $s) {
            $analysis = $this->carbonService->evaluateShipment($s);
            $s->carbon_analysis = $analysis;
            $totalCo2Kg += $analysis['total_co2_kg'];
            $mode = $s->carrier?->mode ?? 'SEA';
            $co2ByMode[$mode] = ($co2ByMode[$mode] ?? 0) + $analysis['total_co2_kg'];
        }

        // Chart 1: Status distribution
        $statusCounts = [
            'CREATED' => $allShipments->where('status', 'CREATED')->count(),
            'BOOKED' => $allShipments->where('status', 'BOOKED')->count(),
            'PICKED_UP' => $allShipments->where('status', 'PICKED_UP')->count(),
            'IN_TRANSIT' => $allShipments->where('status', 'IN_TRANSIT')->count(),
            'DELIVERED' => $allShipments->where('status', 'DELIVERED')->count(),
        ];

        // Chart 2: Destination Countries breakdown
        $destinationCounts = [];
        foreach ($allShipments as $s) {
            $cName = $s->destination?->country_name ?? 'Unknown';
            $destinationCounts[$cName] = ($destinationCounts[$cName] ?? 0) + 1;
        }
        arsort($destinationCounts);
        $topDestinations = array_slice($destinationCounts, 0, 7, true);

        // Chart 3: Delay Severity & Delayed Shipments breakdown
        $delayedShipments = [];
        $severityCounts = ['ON_TIME' => 0, 'LOW' => 0, 'MEDIUM' => 0, 'HIGH' => 0];

        foreach ($allShipments as $s) {
            $eval = $this->etaService->evaluateShipment($s);
            $s->eta_analysis = $eval;
            $sev = $eval['severity'] ?? 'ON_TIME';
            $severityCounts[$sev] = ($severityCounts[$sev] ?? 0) + 1;
            if ($eval['is_delayed']) {
                $delayedShipments[] = $s;
            }
        }
        $delayedCount = count($delayedShipments);

        // Chokepoint Maritime Status
        $chokepoints = [
            ['name' => 'Strait of Malacca', 'region' => 'Indonesia / Singapore', 'status' => 'NORMAL', 'traffic' => 'Very Heavy (84k ships/yr)', 'advisory' => 'Clear passage with standard TSS vigilance.'],
            ['name' => 'Suez Canal', 'region' => 'Egypt', 'status' => 'CONGESTED', 'traffic' => 'Diverted (Cape of Good Hope)', 'advisory' => 'Major carriers applying rerouting surcharges.'],
            ['name' => 'Bab-el-Mandeb', 'region' => 'Red Sea / Yemen', 'status' => 'ALERT', 'traffic' => 'Armed Escort Required', 'advisory' => 'Restricted night navigation and joint naval patrol.'],
            ['name' => 'Panama Canal', 'region' => 'Panama', 'status' => 'NORMAL', 'traffic' => 'Draft Depth Restored', 'advisory' => 'Water levels normalized at Gatun Lake.'],
            ['name' => 'Strait of Hormuz', 'region' => 'Persian Gulf', 'status' => 'MONITORED', 'traffic' => 'Heavy Oil Tanker Transit', 'advisory' => 'Heightened surveillance near UAE territorial waters.'],
        ];

        // Rule-Based Exception Resolution Matrix
        $ruleRecommendations = [
            'CUSTOMS_HOLD' => [
                'action' => 'Verifikasi Dokumen Pabean & Form B-2',
                'steps' => 'Unggah phytosanitary / CoO melalui portal Bea Cukai atau PortBase. Koordinasikan dengan forwarder.',
                'priority' => 'CRITICAL'
            ],
            'WEATHER_DELAY' => [
                'action' => 'Pemutakhiran Jadwal & Notifikasi Consignee',
                'steps' => 'Terbitkan penyesuaian ETA +18-24 jam. Pantau buoy gelombang dan angin Open-Meteo.',
                'priority' => 'HIGH'
            ],
            'PORT_CONGESTION' => [
                'action' => 'Pengajuan Prioritas Sandar & Diversi Reliever',
                'steps' => 'Koordinasi dengan otoritas pelabuhan untuk terminal off-dock atau feeder relay.',
                'priority' => 'MEDIUM'
            ],
            'DAMAGED' => [
                'action' => 'Klaim Asuransi Kelautan & Pemeriksaan Surveyor',
                'steps' => 'Buka klaim polis Marine Cargo Insurance dan minta Joint Cargo Survey Report.',
                'priority' => 'CRITICAL'
            ],
            'MISROUTED' => [
                'action' => 'Rerouting Multimoda & Koreksi Waybill',
                'steps' => 'Instruksikan carrier untuk transshipment darurat ke pelabuhan transit terdekat.',
                'priority' => 'HIGH'
            ],
            'DOCUMENTATION_ISSUE' => [
                'action' => 'Koreksi Data Bill of Lading / Packing List',
                'steps' => 'Terbitkan telex release koreksi berat kotor dan nomor kontainer.',
                'priority' => 'MEDIUM'
            ],
        ];

        // Recent Live Milestone Events Feed (Strictly scoped by role to prevent data leakage)
        $recentEventsQuery = TrackingEvent::with(['shipment.origin', 'shipment.destination', 'shipment.carrier']);
        if ($user && $user->isCustomer()) {
            $recentEventsQuery->whereHas('shipment', fn($q) => $q->where('customer_id', $user->id));
        }
        $recentEvents = $recentEventsQuery->orderBy('recorded_at', 'desc')->take(6)->get();

        // Role-scoped Export Order & RFQ Summary
        $ordersQuery = Order::with(['user', 'shipment']);
        if ($user && $user->isCustomer()) {
            $ordersQuery->where('user_id', $user->id);
        }
        $scopedOrders = $ordersQuery->latest()->get();
        $orderStats = [
            'total' => $scopedOrders->count(),
            'pending_quotes' => $scopedOrders->whereIn('status', ['MENUNGGU_PENAWARAN', 'MENUNGGU_PERSETUJUAN_CUSTOMER'])->count(),
            'pending_payment' => $scopedOrders->whereIn('status', ['PENDING_PAYMENT', 'MENUNGGU_PEMBAYARAN'])->count(),
            'active_processing' => $scopedOrders->whereIn('status', ['PAID', 'PEMBAYARAN_DIVERIFIKASI', 'PROCESSING', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM', 'DALAM_PENGIRIMAN', 'SHIPPED'])->count(),
            'completed' => $scopedOrders->whereIn('status', ['COMPLETED', 'SELESAI', 'TERKIRIM'])->count(),
        ];
        $recentOrders = $scopedOrders->take(5);

        $dashboardShipmentsJson = $this->buildShipmentsStore($allShipments);

        return view('dashboard.index', compact(
            'totalShipments',
            'inTransitCount',
            'deliveredCount',
            'delayedCount',
            'pendingCount',
            'activeExceptionsCount',
            'openExceptions',
            'totalCo2Kg',
            'co2ByMode',
            'statusCounts',
            'topDestinations',
            'severityCounts',
            'delayedShipments',
            'chokepoints',
            'ruleRecommendations',
            'recentEvents',
            'allShipments',
            'dashboardShipmentsJson',
            'orderStats',
            'recentOrders',
            'user'
        ));
    }

    public function shipmentsData(Request $request)
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'customer', 'exceptions']);
        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }
        $shipments = $query->get();
        foreach ($shipments as $s) {
            $s->eta_analysis = $this->etaService->evaluateShipment($s);
            $s->carbon_analysis = $this->carbonService->evaluateShipment($s);
        }

        return response()->json([
            'shipments' => $this->buildShipmentsStore($shipments),
        ]);
    }

    protected function buildShipmentsStore($shipments)
    {
        return $shipments->map(function ($s) {
            $mode = $s->carrier?->mode ?? 'SEA';
            $progress = match ($s->status) {
                'CREATED' => 5,
                'BOOKED' => 15,
                'PICKED_UP' => 30,
                'IN_TRANSIT' => 60,
                'DELIVERED' => 100,
                default => 50,
            };

            $routeMeta = ($s->origin && $s->destination)
                ? $this->routingService->getRouteWithMeta($s->origin, $s->destination, $mode)
                : ['coordinates' => [], 'route_available' => false, 'distance_km' => 0, 'route_note' => ''];

            return [
                'id' => $s->id,
                'ref' => $s->reference,
                'o' => $s->origin?->code ?? 'IDJKT',
                'origin_city' => $s->origin?->city ?? 'Jakarta',
                'origin_lat' => (float) ($s->origin?->latitude ?? -6.1044),
                'origin_lon' => (float) ($s->origin?->longitude ?? 106.8833),
                'd' => $s->destination?->code ?? 'NLRTM',
                'dest_city' => $s->destination?->city ?? 'Rotterdam',
                'dest_country' => $s->destination?->country_name ?? 'Netherlands',
                'dest_country_code' => $s->destination?->country_code ?? 'NL',
                'dest_lat' => (float) ($s->destination?->latitude ?? 51.95),
                'dest_lon' => (float) ($s->destination?->longitude ?? 4.13),
                'mode' => $mode,
                'carrier' => $s->carrier?->name ?? 'CargoTrace Carrier',
                'cargo' => $s->cargo_type,
                'st' => $s->status,
                'weight_kg' => (float) $s->weight_kg,
                'delay_hours' => (float) ($s->eta_analysis['delay_hours'] ?? 0),
                'severity' => $s->eta_analysis['severity'] ?? 'ON_TIME',
                'distance_km' => (float) ($routeMeta['distance_km'] ?? $s->carbon_analysis['distance_km'] ?? 0),
                'co2_kg' => (float) ($s->carbon_analysis['total_co2_kg'] ?? 0),
                'progress_pct' => $progress,
                'expected_departure_ts' => $s->expected_departure ? $s->expected_departure->timestamp * 1000 : null,
                'expected_arrival_ts' => $s->expected_arrival ? $s->expected_arrival->timestamp * 1000 : null,
                'eta' => $s->expected_arrival?->format('d M Y H:i') ?? '-',
                'detail_url' => route('shipments.show', $s->id),
                'route_available' => (bool) ($routeMeta['route_available'] ?? false),
                'route_note' => $routeMeta['route_note'] ?? '',
                'route_pts' => $routeMeta['coordinates'] ?? [],
            ];
        })->values();
    }
}
