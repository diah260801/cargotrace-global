<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandingWebController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $originCount = Location::where('is_origin', true)->count();
        $destCount = Location::where('is_origin', false)->count();
        $totalShipments = Shipment::count();
        $totalTonnage = round(Shipment::sum('weight_kg') / 1000, 1);

        $sampleShipments = Shipment::with(['origin', 'destination', 'carrier'])
            ->latest()
            ->take(6)
            ->get();

        return view('landing', compact(
            'originCount',
            'destCount',
            'totalShipments',
            'totalTonnage',
            'sampleShipments'
        ));
    }
}
