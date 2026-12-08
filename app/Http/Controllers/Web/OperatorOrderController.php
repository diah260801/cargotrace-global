<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperatorOrderController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(Auth::user()->isStaff(), 403);

        $query = Order::with(['user', 'items', 'payment']);
        if ($status = $request->string('status')->value()) {
            $query->where('status', $status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('operator.orders.index', compact('orders'));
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
                $order->update(['status' => 'PAID']);
                $msg = "Pembayaran pesanan {$order->order_number} telah diverifikasi.";
            } else {
                $payment->update([
                    'status' => 'REJECTED',
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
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
            'status' => ['required', 'in:PENDING_PAYMENT,PAID,PROCESSING,SHIPPED,COMPLETED,CANCELLED'],
        ]);

        $order->update(['status' => $validated['status']]);

        UserNotification::create([
            'user_id' => $order->user_id,
            'title' => "Status Pesanan {$order->order_number}",
            'message' => "Status pesanan Anda diperbarui menjadi {$validated['status']}.",
            'type' => 'ORDER_STATUS',
        ]);

        return back()->with('success', "Status pesanan {$order->order_number} diperbarui.");
    }
}
