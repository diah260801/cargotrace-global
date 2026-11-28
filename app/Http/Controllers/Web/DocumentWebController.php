<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DocumentWebController extends Controller
{
    /**
     * Commercial Invoice (Simulated Export Document)
     */
    public function invoice(Shipment $shipment)
    {
        Gate::authorize('view', $shipment);
        $shipment->load(['customer', 'origin', 'destination', 'carrier', 'items']);

        return view('documents.invoice', compact('shipment'));
    }

    /**
     * Export Packing List
     */
    public function packingList(Shipment $shipment)
    {
        Gate::authorize('view', $shipment);
        $shipment->load(['customer', 'origin', 'destination', 'carrier', 'items']);

        return view('documents.packing_list', compact('shipment'));
    }

    /**
     * Bill of Lading (B/L) for Sea or Air Waybill (AWB) for Air
     */
    public function billOfLading(Shipment $shipment)
    {
        Gate::authorize('view', $shipment);
        $shipment->load(['customer', 'origin', 'destination', 'carrier', 'items']);

        $isAir = $shipment->carrier?->mode === 'AIR';

        return view('documents.bill_of_lading', compact('shipment', 'isAir'));
    }

    /**
     * Customs Compliance Checklist per Destination Country (from config/customs.php)
     */
    public function customsChecklist(Shipment $shipment)
    {
        Gate::authorize('view', $shipment);
        $shipment->load(['destination']);

        $countryCode = $shipment->destination?->country_code ?? 'OTHER';

        $regionKey = match ($countryCode) {
            'NL', 'DE', 'GB' => 'EU',
            'US' => 'US',
            'AU' => 'AU',
            'AE', 'SA' => 'GULF',
            default => 'ASIA',
        };

        $customsConfig = config("customs.regions.{$regionKey}", config('customs.regions.ASIA'));

        return view('documents.customs_checklist', compact('shipment', 'customsConfig', 'regionKey'));
    }
}
