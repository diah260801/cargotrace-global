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
    public function index(): View
    {
        $orders = Order::with(['items', 'payment'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_unless($order->user_id === Auth::id() || Auth::user()->isStaff(), 403);
        $order->load(['items.product', 'payment.verifier', 'shipment']);

        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request): RedirectResponse
    {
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
        }

        return back()->with('success', 'Konfirmasi pembayaran dikirim dan menunggu verifikasi Operator.');
    }
}
