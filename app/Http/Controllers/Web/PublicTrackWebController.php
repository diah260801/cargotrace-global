<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Services\EtaService;
use Illuminate\Http\Request;

class PublicTrackWebController extends Controller
{
    public function __construct(protected EtaService $etaService) {}

    /**
     * Public tracking page via secret token (#track-xxxx)
     * Throttled to 60 requests per minute
     */
    public function show(string $token)
    {
        if (strlen($token) < 16) {
            abort(404, 'Invalid or expired tracking token.');
        }

        $shipment = Shipment::where('share_token', $token)
            ->with(['origin', 'destination', 'carrier'])
            ->first();

        if (!$shipment) {
            abort(404, 'Shipment not found or public tracking access has been revoked.');
        }

        $eta = $this->etaService->evaluateShipment($shipment);

        // Only NORMAL tracking events exposed to the public
        $normalEvents = $shipment->trackingEvents()
            ->where('kind', 'NORMAL')
            ->orderBy('recorded_at', 'desc')
            ->get();

        return view('public.track', compact('shipment', 'eta', 'normalEvents'));
    }

    /**
     * Public search by reference number (CT-YYMM-NNNN)
     */
    public function search(Request $request)
    {
        $reference = trim($request->query('ref', ''));

        if (empty($reference)) {
            return view('public.search', ['shipment' => null]);
        }

        $shipment = Shipment::where('reference', $reference)
            ->with(['origin', 'destination', 'carrier'])
            ->first();

        $eta = null;
        $normalEvents = collect();

        if ($shipment) {
            $eta = $this->etaService->evaluateShipment($shipment);
            $normalEvents = $shipment->trackingEvents()
                ->where('kind', 'NORMAL')
                ->orderBy('recorded_at', 'desc')
                ->get();
        }

        return view('public.search', compact('shipment', 'eta', 'normalEvents', 'reference'));
    }
}
