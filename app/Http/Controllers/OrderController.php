<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display the authenticated customer's order history.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        assert($user !== null);

        $orders = $user->orders()
            ->with(['restaurant', 'payment', 'items'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /**
     * Display order details and status tracking for the owning customer.
     */
    public function show(Request $request, Order $order): View
    {
        $user = $request->user();
        abort_if($user === null || $order->user_id !== $user->id, 403);

        $order->load(['restaurant', 'items.food', 'payment']);

        $trackingSteps = [
            Order::STATUS_PENDING => 'Pending',
            Order::STATUS_CONFIRMED => 'Confirmed',
            Order::STATUS_PREPARING => 'Preparing',
            Order::STATUS_READY_FOR_DELIVERY => 'Ready for Delivery',
            Order::STATUS_DELIVERING => 'Delivering',
            Order::STATUS_COMPLETED => 'Completed',
        ];

        return view('orders.show', compact('order', 'trackingSteps'));
    }

    /**
     * Show the QR payment page for an order.
     */
    public function payment(Request $request, Order $order): View|RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null || $order->user_id !== $user->id, 403);

        $order->load(['payment', 'items']);

        if ($order->payment_method !== Order::PAYMENT_QR) {
            return redirect()->route('orders.show', $order);
        }

        $qrAccountName = Setting::getValue('qr_payment_account_name', 'FoodExpress Co., Ltd');
        $qrAccountNumber = Setting::getValue('qr_payment_account_number', '000 123 456');

        return view('orders.payment', compact('order', 'qrAccountName', 'qrAccountNumber'));
    }

    /**
     * Confirm QR payment with a transaction reference.
     */
    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        abort_if($user === null || $order->user_id !== $user->id, 403);

        if ($order->payment_method !== Order::PAYMENT_QR) {
            return redirect()->route('orders.show', $order)->with('error', 'This order uses Cash on Delivery.');
        }

        $validated = $request->validate([
            'transaction_reference' => ['required', 'string', 'min:4', 'max:100', 'unique:payments,transaction_reference'],
        ]);

        $payment = $order->payment;

        if ($payment === null) {
            $payment = Payment::query()->create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'payment_method' => Order::PAYMENT_QR,
                'amount' => $order->total,
                'status' => Payment::STATUS_PENDING,
            ]);
        }

        if ($payment->status === Payment::STATUS_PAID) {
            return redirect()->route('orders.show', $order)->with('success', 'Payment has already been confirmed.');
        }

        $payment->update([
            'status' => Payment::STATUS_PAID,
            'transaction_reference' => trim((string) $validated['transaction_reference']),
            'paid_at' => now(),
        ]);

        if ($order->status === Order::STATUS_PENDING) {
            $order->update([
                'status' => Order::STATUS_CONFIRMED,
            ]);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'QR payment recorded! Your order is now Confirmed.');
    }
}
