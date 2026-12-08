<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OperatorOrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $query = Order::with(['user', 'items.product', 'payment', 'shipment', 'shipments']);
        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();
        $origins = Location::where('is_origin', true)->orderBy('name')->get();
        $destinations = Location::where('is_origin', false)->orderBy('name')->get();
        $carriers = Carrier::orderBy('name')->get();

        return view('operator.orders.index', compact('orders', 'origins', 'destinations', 'carriers'));
    }

    public function sendQuote(Request $request, Order $order): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $validated = $request->validate([
            'quoted_shipping_fee' => ['required', 'numeric', 'min:0'],
            'quoted_total_amount' => ['nullable', 'numeric', 'min:0'],
            'quote_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $shippingFee = (float) $validated['quoted_shipping_fee'];
        $totalAmount = isset($validated['quoted_total_amount']) && $validated['quoted_total_amount'] !== ''
            ? (float) $validated['quoted_total_amount']
            : ((float) $order->subtotal_amount + $shippingFee);

        $order->update([
            'shipping_fee' => $shippingFee,
            'quoted_shipping_fee' => $shippingFee,
            'quoted_total_amount' => $totalAmount,
            'total_amount' => $totalAmount,
            'quote_notes' => $validated['quote_notes'] ?? null,
            'quoted_by' => Auth::id(),
            'quoted_at' => now(),
            'status' => 'MENUNGGU_PERSETUJUAN_CUSTOMER',
        ]);

        UserNotification::create([
            'user_id' => $order->user_id,
            'title' => "Penawaran Ekspor {$order->order_number} Siap",
            'message' => "Operator telah mengirim penawaran resmi dengan total Rp " . number_format($totalAmount, 0, ',', '.') . ". Silakan tinjau & setujui.",
            'type' => 'QUOTE_SENT',
        ]);

        return back()->with('success', "Penawaran untuk {$order->order_number} berhasil dikirim ke Customer.");
    }

    public function verifyPayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $validated = $request->validate([
            'action' => ['required', 'in:VERIFY,REJECT'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $payment = $order->payment;
            if (! $payment) {
                return;
            }

            if ($validated['action'] === 'VERIFY') {
                $payment->update([
                    'status' => 'VERIFIED',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                ]);
                $order->update([
                    'status' => 'PAID',
                    'payment_status' => 'VERIFIED',
                    'preparation_status' => 'PREPARING',
                ]);
                $msg = "Pembayaran pesanan {$order->order_number} telah diverifikasi.";
            } else {
                $payment->update([
                    'status' => 'REJECTED',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                ]);
                $order->update([
                    'payment_status' => 'REJECTED',
                ]);
                $msg = "Pembayaran pesanan {$order->order_number} ditolak. Silakan periksa kode referensi.";
            }

            UserNotification::create([
                'user_id' => $order->user_id,
                'title' => "Update Pembayaran {$order->order_number}",
                'message' => $msg,
                'type' => 'PAYMENT_STATUS',
            ]);
        });

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:PENDING_PAYMENT,PAID,PROCESSING,SHIPPED,COMPLETED,CANCELLED,MENUNGGU_PENINJAUAN,MENUNGGU_PENAWARAN,MENUNGGU_PERSETUJUAN_CUSTOMER,MENUNGGU_PEMBAYARAN,PEMBAYARAN_DIVERIFIKASI,PERSIAPAN_BARANG,SIAP_DIKIRIM,DALAM_PENGIRIMAN,TERKIRIM,SELESAI,DIBATALKAN',
            ],
        ]);

        $prepMap = [
            'PERSIAPAN_BARANG' => 'PREPARING',
            'PROCESSING' => 'PREPARING',
            'SIAP_DIKIRIM' => 'READY_TO_SHIP',
            'DALAM_PENGIRIMAN' => 'HANDED_OVER',
            'SHIPPED' => 'HANDED_OVER',
        ];

        $updates = ['status' => $validated['status']];
        if (isset($prepMap[$validated['status']])) {
            $updates['preparation_status'] = $prepMap[$validated['status']];
        }

        $order->update($updates);

        UserNotification::create([
            'user_id' => $order->user_id,
            'title' => "Status Pesanan {$order->order_number}",
            'message' => "Status pesanan Anda diperbarui menjadi {$order->fresh()->status_label}.",
            'type' => 'ORDER_STATUS',
        ]);

        return back()->with('success', "Status pesanan {$order->order_number} diperbarui.");
    }

    public function createShipment(Request $request, Order $order): RedirectResponse
    {
        abort_unless(Auth::user()->isStaff(), 403);

        if (! in_array($order->status, ['PAID', 'PEMBAYARAN_DIVERIFIKASI', 'PROCESSING', 'PERSIAPAN_BARANG', 'SIAP_DIKIRIM'], true)
            && $order->payment_status !== 'VERIFIED') {
            return back()->withErrors(['shipment' => 'Pembayaran pesanan harus diverifikasi sebelum membuat data pengiriman (shipment).']);
        }

        $validated = $request->validate([
            'origin_id' => ['required', 'exists:locations,id'],
            'destination_id' => ['required', 'exists:locations,id', 'different:origin_id'],
            'carrier_id' => ['required', 'exists:carriers,id'],
            'expected_departure' => ['required', 'date'],
            'expected_arrival' => ['required', 'date', 'after:expected_departure'],
        ]);

        $shipment = DB::transaction(function () use ($order, $validated) {
            $order->load('items.product');
            $totalWeight = 0.0;
            $cargoNames = [];
            foreach ($order->items as $item) {
                $unitWeight = $item->product?->weight_kg ?? 1.0;
                $totalWeight += $unitWeight * $item->quantity;
                $cargoNames[] = "{$item->product_name} ({$item->quantity} {$item->unit})";
            }

            $reference = 'EXP-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
            $shipment = new Shipment([
                'reference' => $reference,
                'customer_id' => $order->user_id,
                'order_id' => $order->id,
                'handler_id' => Auth::id(),
                'carrier_id' => $validated['carrier_id'],
                'origin_id' => $validated['origin_id'],
                'destination_id' => $validated['destination_id'],
                'cargo_type' => Str::limit(implode(', ', $cargoNames), 120),
                'weight_kg' => max(1.0, round($totalWeight, 2)),
                'volume_m3' => max(0.2, round($totalWeight / 350, 2)),
                'expected_departure' => $validated['expected_departure'],
                'expected_arrival' => $validated['expected_arrival'],
                'share_token' => Str::random(24),
            ]);
            $shipment->status = 'BOOKED';
            $shipment->save();

            $originLoc = Location::find($validated['origin_id']);
            TrackingEvent::create([
                'shipment_id' => $shipment->id,
                'kind' => 'NORMAL',
                'status_at_time' => 'BOOKED',
                'location_name' => $originLoc?->name ?? 'Pelabuhan Asal Indonesia',
                'latitude' => $originLoc?->latitude,
                'longitude' => $originLoc?->longitude,
                'milestone_percentage' => 15,
                'description' => "Shipment dibuat dari Pesanan {$order->order_number} (tujuan {$order->destination_country}).",
                'recorded_at' => now(),
            ]);

            $order->update([
                'shipment_id' => $order->shipment_id ?? $shipment->id,
                'status' => 'SIAP_DIKIRIM',
                'preparation_status' => 'READY_TO_SHIP',
            ]);

            UserNotification::create([
                'user_id' => $order->user_id,
                'title' => "Resi Pengiriman {$shipment->reference} Terbit",
                'message' => "Pesanan {$order->order_number} telah dijadwalkan untuk pengiriman ekspor dengan nomor resi {$shipment->reference}.",
                'type' => 'SHIPMENT_CREATED',
            ]);

            return $shipment;
        });

        return back()->with('success', "Shipment {$shipment->reference} berhasil dibuat dan dihubungkan ke pesanan {$order->order_number}.");
    }
}
