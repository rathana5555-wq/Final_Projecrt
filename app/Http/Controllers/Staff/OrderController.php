<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Display incoming orders for staff and admin processing.
     */
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $orders = Order::query()
            ->with(['user', 'restaurant', 'items', 'payment'])
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('order_number', 'like', "%{$search}%")
                        ->orWhere('delivery_name', 'like', "%{$search}%")
                        ->orWhere('delivery_phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $statuses = Order::statusLabels();

        return view('staff.orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    /**
     * Show detailed order information for staff and admin.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'restaurant', 'items.food', 'payment']);
        $statuses = Order::statusLabels();

        return view('staff.orders.show', compact('order', 'statuses'));
    }

    /**
     * Update an order's status and synchronize COD payment on completion.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Order::statuses())],
        ]);

        $newStatus = (string) $validated['status'];

        $order->update([
            'status' => $newStatus,
        ]);

        $payment = $order->payment;
        if (
            $newStatus === Order::STATUS_COMPLETED
            && $payment !== null
            && $order->payment_method === Order::PAYMENT_COD
            && $payment->status === Payment::STATUS_PENDING
        ) {
            $payment->update([
                'status' => Payment::STATUS_PAID,
                'paid_at' => now(),
            ]);
        }

        return back()->with('success', "Order {$order->order_number} updated to {$order->statusLabel()}.");
    }
}
