<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMasterDataController extends Controller
{
    public function auditLogs()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        $logs = AuditLog::with('user:id,name,email,role')
            ->orderByDesc('id')
            ->paginate(25);

        return view('admin.audit-logs', compact('logs'));
    }

    public function masterData()
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        $carriers = Carrier::orderBy('name')->get();
        $locations = Location::orderByDesc('is_origin')->orderBy('name')->get();

        return view('admin.master-data', compact('carriers', 'locations'));
    }

    public function storeCarrier(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        $data = $request->validate([
            'code' => 'required|string|max:30|unique:carriers,code',
            'name' => 'required|string|max:120',
            'mode' => 'required|string|in:SEA,AIR,TRUCK,MULTIMODAL',
            'contact' => 'nullable|string|max:120',
        ]);

        $carrier = Carrier::create($data + ['active' => true]);
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATED',
            'entity_type' => 'Carrier',
            'entity_id' => $carrier->id,
            'new_values' => $carrier->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Carrier {$carrier->name} berhasil ditambahkan.");
    }

    public function storeLocation(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:locations,code',
            'name' => 'required|string|max:120',
            'city' => 'required|string|max:100',
            'country_code' => 'required|string|size:2',
            'country_name' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'currency' => 'nullable|string|max:10',
            'customs_duty_rate' => 'nullable|numeric|min:0|max:100',
            'is_origin' => 'nullable|boolean',
        ]);

        $location = Location::create($data + ['is_origin' => $request->boolean('is_origin')]);
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'CREATED',
            'entity_type' => 'Location',
            'entity_id' => $location->id,
            'new_values' => $location->toArray(),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Lokasi {$location->city} ({$location->code}) berhasil ditambahkan.");
    }
}
