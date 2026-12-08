<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoCommerceSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $operator = User::where('role', 'operator')->first();
        $products = Product::where('is_active', true)->get();
        $origins = Location::where('is_origin', true)->get();
        $destinations = Location::where('is_origin', false)->get();
        $seaCarrier = Carrier::where('mode', 'SEA')->first();
        $airCarrier = Carrier::where('mode', 'AIR')->first();

        if ($customers->isEmpty() || $products->isEmpty() || $origins->isEmpty() || $destinations->isEmpty() || ! $seaCarrier || ! $airCarrier) {
            return;
        }

        $scenarios = [
            ['num' => 'ORD-DEMO-001', 'type' => 'DIRECT', 'status' => 'MENUNGGU_PENINJAUAN', 'pay' => 'WAITING_VERIFICATION', 'prep' => 'NOT_STARTED', 'mode' => 'SEA', 'ship' => null],
            ['num' => 'ORD-DEMO-002', 'type' => 'DIRECT', 'status' => 'MENUNGGU_PENINJAUAN', 'pay' => 'UNPAID', 'prep' => 'NOT_STARTED', 'mode' => 'AIR', 'ship' => null],
            ['num' => 'ORD-DEMO-003', 'type' => 'QUOTE', 'status' => 'MENUNGGU_PENAWARAN', 'pay' => 'UNPAID', 'prep' => 'NOT_STARTED', 'mode' => 'SEA', 'ship' => null],
            ['num' => 'ORD-DEMO-004', 'type' => 'QUOTE', 'status' => 'MENUNGGU_PENAWARAN', 'pay' => 'UNPAID', 'prep' => 'NOT_STARTED', 'mode' => 'AIR', 'ship' => null],
            ['num' => 'ORD-DEMO-005', 'type' => 'QUOTE', 'status' => 'MENUNGGU_PERSETUJUAN_CUSTOMER', 'pay' => 'UNPAID', 'prep' => 'NOT_STARTED', 'mode' => 'SEA', 'ship' => null],
            ['num' => 'ORD-DEMO-006', 'type' => 'DIRECT', 'status' => 'MENUNGGU_PEMBAYARAN', 'pay' => 'WAITING_VERIFICATION', 'prep' => 'NOT_STARTED', 'mode' => 'SEA', 'ship' => null],
            ['num' => 'ORD-DEMO-007', 'type' => 'DIRECT', 'status' => 'PEMBAYARAN_DIVERIFIKASI', 'pay' => 'VERIFIED', 'prep' => 'PREPARING', 'mode' => 'SEA', 'ship' => 'CREATED'],
            ['num' => 'ORD-DEMO-008', 'type' => 'DIRECT', 'status' => 'PERSIAPAN_BARANG', 'pay' => 'VERIFIED', 'prep' => 'PREPARING', 'mode' => 'AIR', 'ship' => 'CREATED'],
            ['num' => 'ORD-DEMO-009', 'type' => 'QUOTE', 'status' => 'PERSIAPAN_BARANG', 'pay' => 'VERIFIED', 'prep' => 'PREPARING', 'mode' => 'SEA', 'ship' => 'BOOKED'],
            ['num' => 'ORD-DEMO-010', 'type' => 'DIRECT', 'status' => 'SIAP_DIKIRIM', 'pay' => 'VERIFIED', 'prep' => 'READY_TO_SHIP', 'mode' => 'SEA', 'ship' => 'BOOKED'],
            ['num' => 'ORD-DEMO-011', 'type' => 'DIRECT', 'status' => 'SIAP_DIKIRIM', 'pay' => 'VERIFIED', 'prep' => 'READY_TO_SHIP', 'mode' => 'AIR', 'ship' => 'PICKED_UP'],
            ['num' => 'ORD-DEMO-012', 'type' => 'DIRECT', 'status' => 'DALAM_PENGIRIMAN', 'pay' => 'VERIFIED', 'prep' => 'HANDED_OVER', 'mode' => 'SEA', 'ship' => 'IN_TRANSIT'],
            ['num' => 'ORD-DEMO-013', 'type' => 'QUOTE', 'status' => 'DALAM_PENGIRIMAN', 'pay' => 'VERIFIED', 'prep' => 'HANDED_OVER', 'mode' => 'AIR', 'ship' => 'IN_TRANSIT'],
            ['num' => 'ORD-DEMO-014', 'type' => 'DIRECT', 'status' => 'DALAM_PENGIRIMAN', 'pay' => 'VERIFIED', 'prep' => 'HANDED_OVER', 'mode' => 'SEA', 'ship' => 'IN_TRANSIT'],
            ['num' => 'ORD-DEMO-015', 'type' => 'DIRECT', 'status' => 'DALAM_PENGIRIMAN', 'pay' => 'VERIFIED', 'prep' => 'HANDED_OVER', 'mode' => 'SEA', 'ship' => 'IN_TRANSIT'],
            ['num' => 'ORD-DEMO-016', 'type' => 'DIRECT', 'status' => 'TERKIRIM', 'pay' => 'VERIFIED', 'prep' => 'HANDED_OVER', 'mode' => 'AIR', 'ship' => 'DELIVERED'],
            ['num' => 'ORD-DEMO-017', 'type' => 'QUOTE', 'status' => 'SELESAI', 'pay' => 'VERIFIED', 'prep' => 'HANDED_OVER', 'mode' => 'SEA', 'ship' => 'DELIVERED'],
            ['num' => 'ORD-DEMO-018', 'type' => 'DIRECT', 'status' => 'DIBATALKAN', 'pay' => 'REJECTED', 'prep' => 'NOT_STARTED', 'mode' => 'SEA', 'ship' => null],
        ];

        $shipCounter = 1;

        foreach ($scenarios as $idx => $sc) {
            $customer = $customers[$idx % $customers->count()];
            $product = $products[$idx % $products->count()];
            $origin = $origins[$idx % $origins->count()];
            $destination = $destinations[$idx % $destinations->count()];
            $qty = max(1, (int) ($product->moq ?? 2));
            $subtotal = $product->price * $qty;
            $shippingFee = $sc['mode'] === 'AIR' ? 950000 : 450000;
            $total = $subtotal + $shippingFee;

            $order = Order::firstOrCreate(
                ['order_number' => $sc['num']],
                [
                    'order_type' => $sc['type'],
                    'user_id' => $customer->id,
                    'recipient_name' => $customer->name,
                    'recipient_phone' => $customer->phone ?? '+62-811-0000-111',
                    'destination_country' => $destination->country_name,
                    'transport_mode' => $sc['mode'],
                    'incoterms' => $sc['mode'] === 'AIR' ? 'CIF' : 'FOB',
                    'shipping_address' => "{$destination->name}, {$destination->city}, {$destination->country_name}",
                    'notes' => 'Data demo terhubung untuk pengujian alur ekspor & peta CargoTrace.',
                    'subtotal_amount' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'quoted_shipping_fee' => $sc['type'] === 'QUOTE' ? $shippingFee : null,
                    'quoted_total_amount' => $sc['type'] === 'QUOTE' ? $total : null,
                    'quote_notes' => $sc['status'] === 'MENUNGGU_PERSETUJUAN_CUSTOMER' ? 'Estimasi pengiriman ekspor via ' . $sc['mode'] : null,
                    'quoted_by' => $sc['type'] === 'QUOTE' && $sc['status'] !== 'MENUNGGU_PENAWARAN' ? $operator?->id : null,
                    'quoted_at' => $sc['type'] === 'QUOTE' && $sc['status'] !== 'MENUNGGU_PENAWARAN' ? now()->subDays(2) : null,
                    'customer_approved_at' => in_array($sc['pay'], ['VERIFIED', 'WAITING_VERIFICATION']) && $sc['type'] === 'QUOTE' ? now()->subDay() : null,
                    'total_amount' => $total,
                    'status' => $sc['status'],
                    'payment_status' => $sc['pay'],
                    'preparation_status' => $sc['prep'],
                ]
            );

            if ($order->items()->count() === 0) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit' => $product->unit,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $subtotal,
                ]);
            }

            if ($sc['pay'] !== 'UNPAID' && ! $order->payment) {
                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $sc['mode'] === 'AIR' ? 'LETTER_OF_CREDIT' : 'BANK_TRANSFER',
                    'amount' => $total,
                    'status' => $sc['pay'],
                    'reference_code' => 'DEMO-PAY-' . str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT),
                    'proof_notes' => 'Referensi transaksi demo',
                    'verified_by' => $sc['pay'] === 'VERIFIED' ? $operator?->id : null,
                    'verified_at' => $sc['pay'] === 'VERIFIED' ? now()->subHours(12) : null,
                ]);
            }

            if ($sc['ship'] !== null && ! $order->shipment_id) {
                $ref = 'EXP-DEMO-' . str_pad((string) $shipCounter, 3, '0', STR_PAD_LEFT);
                $shipCounter++;
                $carrier = $sc['mode'] === 'AIR' ? $airCarrier : $seaCarrier;

                $shipment = Shipment::where('reference', $ref)->first();
                if (! $shipment) {
                    $shipment = new Shipment([
                        'reference' => $ref,
                        'customer_id' => $customer->id,
                        'order_id' => $order->id,
                        'handler_id' => $operator?->id,
                        'carrier_id' => $carrier->id,
                        'origin_id' => $origin->id,
                        'destination_id' => $destination->id,
                        'cargo_type' => $product->name,
                        'weight_kg' => max(10, round(($product->weight_kg ?? 1.5) * $qty, 2)),
                        'volume_m3' => max(0.5, round($qty * 0.15, 2)),
                        'expected_departure' => now()->subDays(3),
                        'expected_arrival' => $sc['ship'] === 'DELIVERED' ? now()->subHour() : now()->addDays(10),
                        'share_token' => Str::random(24),
                    ]);
                    $shipment->status = $sc['ship'];
                    if ($sc['ship'] === 'DELIVERED') {
                        $shipment->actual_arrival = now()->subHour();
                    }
                    $shipment->save();

                    TrackingEvent::create([
                        'shipment_id' => $shipment->id,
                        'kind' => 'NORMAL',
                        'status_at_time' => $sc['ship'],
                        'location_name' => $sc['ship'] === 'DELIVERED' ? $destination->name : $origin->name,
                        'latitude' => $sc['ship'] === 'DELIVERED' ? $destination->latitude : $origin->latitude,
                        'longitude' => $sc['ship'] === 'DELIVERED' ? $destination->longitude : $origin->longitude,
                        'milestone_percentage' => $sc['ship'] === 'DELIVERED' ? 100 : ($sc['ship'] === 'IN_TRANSIT' ? 50 : 15),
                        'description' => "Data demo pengiriman dari Order {$order->order_number}.",
                        'recorded_at' => now()->subHours(2),
                    ]);
                }

                $order->update(['shipment_id' => $shipment->id]);
            }
        }
    }
}
