<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderWebController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (Auth::user()->isStaff()) {
            return redirect()->route('operator.orders.index');
        }

        $query = Order::with(['items.product', 'payment', 'shipment'])
            ->where('user_id', Auth::id());

        if ($q = $request->string('q')->trim()->value()) {
            $query->where(function ($sub) use ($q) {
                $sub->where('order_number', 'like', "%{$q}%")
                    ->orWhere('destination_country', 'like', "%{$q}%")
                    ->orWhereHas('shipment', fn ($s) => $s->where('reference', 'like', "%{$q}%"));
            });
        }

        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        if ($payStatus = $request->string('payment_status')->value()) {
            $query->where(function ($sub) use ($payStatus) {
                $sub->where('payment_status', $payStatus)
                    ->orWhereHas('payment', fn ($p) => $p->where('status', $payStatus));
            });
        }

        if ($dateFrom = $request->string('date_from')->value()) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->string('date_to')->value()) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function printOrder(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isStaff(), 403);
        $order->load(['user', 'items.product', 'payment.verifier', 'shipment.origin', 'shipment.destination', 'shipment.carrier']);

        return view('orders.print', compact('order'));
    }

    public function printPayment(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isStaff(), 403);
        $order->load(['user', 'payment.verifier']);

        return view('orders.payment_receipt', compact('order'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isStaff(), 403);
        $order->load(['items.product', 'payment.verifier', 'shipment.origin', 'shipment.destination', 'shipment.carrier', 'shipments.origin', 'shipments.destination', 'shipments.carrier']);

        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()?->isCustomer(), 403, 'Hanya Customer yang dapat membuat pesanan produk.');
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:40'],
            'destination_country' => ['required', 'string', 'max:100'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:BANK_TRANSFER,LETTER_OF_CREDIT'],
        ]);

        $cart = Cart::with('items.product')->where('user_id', Auth::id())->first();
        if (! $cart || $cart->items->isEmpty()) {
            return back()->withErrors(['checkout' => 'Keranjang belanja masih kosong.']);
        }

        try {
            $order = DB::transaction(function () use ($cart, $validated) {
                $subtotal = 0;
                $orderItemsData = [];

                foreach ($cart->items as $cartItem) {
                    $product = Product::where('id', $cartItem->product_id)->lockForUpdate()->first();
                    if (! $product || ! $product->is_active) {
                        throw new \RuntimeException("Produk {$cartItem->product?->name} tidak lagi tersedia.");
                    }
                    if ($product->stock < $cartItem->quantity) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi (tersedia {$product->stock}).");
                    }

                    $lineTotal = $product->price * $cartItem->quantity;
                    $subtotal += $lineTotal;

                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit' => $product->unit,
                        'unit_price' => $product->price,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $lineTotal,
                    ];

                    $product->decrement('stock', $cartItem->quantity);
                }

                $shippingFee = 150000;
                $order = Order::create([
                    'order_number' => 'ORD-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                    'user_id' => Auth::id(),
                    'recipient_name' => $validated['recipient_name'],
                    'recipient_phone' => $validated['recipient_phone'],
                    'destination_country' => $validated['destination_country'],
                    'shipping_address' => $validated['shipping_address'],
                    'notes' => $validated['notes'] ?? null,
                    'subtotal_amount' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'total_amount' => $subtotal + $shippingFee,
                    'status' => 'PENDING_PAYMENT',
                ]);

                $order->items()->createMany($orderItemsData);

                Payment::create([
                    'order_id' => $order->id,
                    'payment_method' => $validated['payment_method'],
                    'amount' => $order->total_amount,
                    'status' => 'WAITING_VERIFICATION',
                ]);

                $cart->items()->delete();

                UserNotification::create([
                    'user_id' => Auth::id(),
                    'title' => "Pesanan {$order->order_number} Dibuat",
                    'message' => 'Pesanan berhasil dibuat. Silakan lakukan konfirmasi pembayaran untuk verifikasi Operator.',
                    'type' => 'ORDER_CREATED',
                ]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['checkout' => $e->getMessage()]);
        }

        return redirect()->route('orders.show', $order)->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'reference_code' => ['required', 'string', 'max:80'],
            'proof_notes' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = $order->payment;
        if ($payment && $payment->status !== 'VERIFIED') {
            $payment->update([
                'reference_code' => $validated['reference_code'],
                'proof_notes' => $validated['proof_notes'] ?? null,
                'status' => 'WAITING_VERIFICATION',
            ]);
            $order->update(['payment_status' => 'WAITING_VERIFICATION']);
        }

        return back()->with('success', 'Konfirmasi pembayaran dikirim dan menunggu verifikasi Operator.');
    }

    public function requestQuote(Request $request): RedirectResponse
    {
        abort_unless(Auth::user()?->isCustomer(), 403, 'Hanya Customer yang dapat mengajukan penawaran produk.');
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'destination_country' => ['required', 'string', 'max:100'],
            'transport_mode' => ['required', 'in:SEA,AIR,TRUCK,MULTIMODAL'],
            'incoterms' => ['required', 'in:FOB,CIF,EXW,DDP'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $product = Product::where('id', $validated['product_id'])->where('is_active', true)->firstOrFail();
        $minQty = max(1, (int) ($product->moq ?? 1));
        if ($validated['quantity'] < $minQty) {
            return back()->withErrors(['quantity' => "Jumlah minimal pemesanan ekspor (MOQ) untuk {$product->name} adalah {$minQty} {$product->unit}."])->withInput();
        }
        if ($product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => "Stok {$product->name} tidak mencukupi (tersedia {$product->stock} {$product->unit})."])->withInput();
        }

        $order = DB::transaction(function () use ($product, $validated) {
            $subtotal = $product->price * $validated['quantity'];
            $order = Order::create([
                'order_number' => 'RFQ-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'order_type' => 'QUOTE',
                'user_id' => Auth::id(),
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'destination_country' => $validated['destination_country'],
                'transport_mode' => $validated['transport_mode'],
                'incoterms' => $validated['incoterms'],
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
                'subtotal_amount' => $subtotal,
                'shipping_fee' => 0,
                'total_amount' => $subtotal,
                'status' => 'MENUNGGU_PENAWARAN',
                'payment_status' => 'UNPAID',
                'preparation_status' => 'NOT_STARTED',
            ]);

            $order->items()->create([
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit' => $product->unit,
                'unit_price' => $product->price,
                'quantity' => $validated['quantity'],
                'subtotal' => $subtotal,
            ]);

            UserNotification::create([
                'user_id' => Auth::id(),
                'title' => "Permintaan Penawaran {$order->order_number}",
                'message' => 'Permintaan penawaran ekspor Anda telah dicatat dan menunggu peninjauan Operator CargoTrace.',
                'type' => 'QUOTE_REQUESTED',
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', "Permintaan penawaran {$order->order_number} berhasil dikirim ke Operator.");
    }

    public function respondQuote(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);
        abort_unless($order->status === 'MENUNGGU_PERSETUJUAN_CUSTOMER', 422);

        $validated = $request->validate([
            'decision' => ['required', 'in:APPROVE,REJECT'],
        ]);

        if ($validated['decision'] === 'REJECT') {
            $order->update(['status' => 'DIBATALKAN']);

            return back()->with('success', "Penawaran {$order->order_number} telah ditolak dan dibatalkan.");
        }

        try {
            DB::transaction(function () use ($order) {
                $order->load('items');
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        $product = Product::where('id', $item->product_id)->lockForUpdate()->first();
                        if (! $product || $product->stock < $item->quantity) {
                            throw new \RuntimeException("Stok {$item->product_name} tidak mencukupi untuk menyetujui penawaran.");
                        }
                        $product->decrement('stock', $item->quantity);
                    }
                }

                $order->update([
                    'customer_approved_at' => now(),
                    'status' => 'MENUNGGU_PEMBAYARAN',
                    'payment_status' => 'WAITING_VERIFICATION',
                ]);

                if (! $order->payment) {
                    Payment::create([
                        'order_id' => $order->id,
                        'payment_method' => 'BANK_TRANSFER',
                        'amount' => $order->total_amount,
                        'status' => 'WAITING_VERIFICATION',
                    ]);
                }

                UserNotification::create([
                    'user_id' => $order->user_id,
                    'title' => "Penawaran {$order->order_number} Disetujui",
                    'message' => 'Silakan lanjutkan konfirmasi pembayaran agar Operator dapat memproses pengiriman ekspor.',
                    'type' => 'QUOTE_APPROVED',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['quote' => $e->getMessage()]);
        }

        return back()->with('success', 'Penawaran disetujui! Silakan kirim detail pembayaran untuk verifikasi Operator.');
    }
}
