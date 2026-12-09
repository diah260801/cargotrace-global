<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Support\Facades\Auth;

class ReportWebController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Shipment::with(['origin', 'destination', 'carrier', 'exceptions']);
        if ($user && $user->isCustomer()) {
            $query->where('customer_id', $user->id);
        }

        $shipments = $query->get();
        $total = $shipments->count();
        $delivered = $shipments->where('status', 'DELIVERED')->count();
        $active = $shipments->whereNotIn('status', ['DELIVERED', 'CANCELLED'])->count();
        $delayed = $shipments->filter(fn ($s) => ($s->manual_shift_hours ?? 0) > 0)->count();
        $onTimeRate = $total > 0 ? round((($total - $delayed) / $total) * 100, 1) : 100.0;
        $avgDelayHours = $total > 0 ? round($shipments->avg('manual_shift_hours') ?? 0, 1) : 0.0;

        $loadByMode = ['SEA' => 0.0, 'AIR' => 0.0, 'TRUCK' => 0.0];
        $countByMode = ['SEA' => 0, 'AIR' => 0, 'TRUCK' => 0];
        $totalWeightKg = 0.0;
        $totalVolumeM3 = 0.0;

        foreach ($shipments as $s) {
            $mode = strtoupper($s->carrier?->mode ?? 'SEA');
            if (!isset($loadByMode[$mode])) {
                $mode = 'SEA';
            }
            $w = (float) ($s->weight_kg ?? 0);
            $v = (float) ($s->volume_m3 ?? 0);
            $loadByMode[$mode] += $w;
            $countByMode[$mode]++;
            $totalWeightKg += $w;
            $totalVolumeM3 += $v;
        }

        return view('reports.index', compact(
            'shipments',
            'total',
            'delivered',
            'active',
            'delayed',
            'onTimeRate',
            'avgDelayHours',
            'loadByMode',
            'countByMode',
            'totalWeightKg',
            'totalVolumeM3'
        ));
    }
}
