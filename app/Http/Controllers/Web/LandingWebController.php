<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Shipment;
use App\Services\NewsService;
use Illuminate\Support\Facades\Auth;

class LandingWebController extends Controller
{
    public function __construct(
        protected NewsService $newsService
    ) {}

    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $this->newsService->ensureFreshFeeds();

        $originCount = Location::where('is_origin', true)->count();
        $destCount = Location::where('is_origin', false)->count();
        $totalShipments = Shipment::count();
        $totalTonnage = round(Shipment::sum('weight_kg') / 1000, 1);

        $sampleShipments = Shipment::with(['origin', 'destination', 'carrier'])
            ->latest()
            ->take(6)
            ->get();

        $latestNews = $this->newsService->getViralArticles(null, 6);

        return view('landing', compact(
            'originCount',
            'destCount',
            'totalShipments',
            'totalTonnage',
            'sampleShipments',
            'latestNews'
        ));
    }
}
