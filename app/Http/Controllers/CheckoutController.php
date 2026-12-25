<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(public CartService $cartService) {}

    /**
     * Show the checkout page.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $summary = $this->cartService->summary($request);

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty. Please add food before checking out.');
        }

        $user = $request->user();
        assert($user !== null);

        $addresses = $user->addresses()->orderByDesc('is_default')->latest()->get();
        $paymentMethods = Order::paymentMethods();

        return view('checkout.index', array_merge($summary, [
            'addresses' => $addresses,
            'paymentMethods' => $paymentMethods,
            'user' => $user,
        ]));
    }

    /**
     * Validate and place a new order inside a database transaction.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        assert($user !== null);

        $summary = $this->cartService->summary($request);

        $cart = $summary['cart'];
        if ($summary['items']->isEmpty() || $cart === null) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'address_id' => ['nullable', 'integer'],
            'delivery_name' => ['required_without:address_id', 'nullable', 'string', 'max:255'],
            'delivery_phone' => ['required_without:address_id', 'nullable', 'string', 'max:30'],
            'delivery_address' => ['required_without:address_id', 'nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'save_address' => ['nullable', 'boolean'],
            'payment_method' => ['required', 'string', Rule::in(array_keys(Order::paymentMethods()))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        foreach ($summary['items'] as $item) {
            if (! $item->food->is_available) {
                return redirect()->route('cart.index')->with('error', "{$item->food->name} is no longer available. Please remove it from your cart.");
            }
        }

        $selectedAddress = null;
        if (! empty($validated['address_id'])) {
            $selectedAddress = Address::query()
                ->where('id', (int) $validated['address_id'])
                ->where('user_id', $user->id)
                ->first();

            if ($selectedAddress === null) {
                return back()->withErrors(['address_id' => 'Selected delivery address was not found.'])->withInput();
            }

            $deliveryName = $selectedAddress->recipient_name;
            $deliveryPhone = $selectedAddress->phone;
            $deliveryAddress = $selectedAddress->formattedAddress();
        } else {
            $deliveryName = trim((string) $validated['delivery_name']);
            $deliveryPhone = trim((string) $validated['delivery_phone']);
            $street = trim((string) $validated['delivery_address']);
            $city = trim((string) ($validated['city'] ?? 'Phnom Penh'));
            $deliveryAddress = $city !== '' ? "{$street}, {$city}" : $street;

            if ($request->boolean('save_address')) {
                $selectedAddress = Address::query()->create([
                    'user_id' => $user->id,
                    'label' => 'Saved Address',
                    'recipient_name' => $deliveryName,
                    'phone' => $deliveryPhone,
                    'address_line' => $street,
                    'city' => $city !== '' ? $city : 'Phnom Penh',
                    'is_default' => $user->addresses()->doesntExist(),
                ]);
            }
        }

        /** @var Order $order */
        $order = DB::transaction(function () use ($user, $summary, $cart, $selectedAddress, $deliveryName, $deliveryPhone, $deliveryAddress, $validated): Order {
            $subtotal = 0.0;
            $orderLines = [];

            foreach ($summary['items'] as $item) {
                $food = $item->food;
                $unitPrice = (float) $food->price;
                $lineSubtotal = round($unitPrice * $item->quantity, 2);
                $subtotal += $lineSubtotal;

                $orderLines[] = [
                    'food_id' => $food->id,
                    'food_name' => $food->name,
                    'quantity' => $item->quantity,
                    'price' => $unitPrice,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $subtotal = round($subtotal, 2);
            $deliveryFee = $summary['delivery_fee'];
            $total = round($subtotal + $deliveryFee, 2);

            $order = Order::query()->create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'restaurant_id' => $summary['restaurant_id'],
                'address_id' => $selectedAddress?->id,
                'delivery_name' => $deliveryName,
                'delivery_phone' => $deliveryPhone,
                'delivery_address' => $deliveryAddress,
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,
                'status' => Order::STATUS_PENDING,
                'payment_method' => (string) $validated['payment_method'],
                'notes' => isset($validated['notes']) ? trim((string) $validated['notes']) : null,
            ]);

            foreach ($orderLines as $line) {
                OrderItem::query()->create(array_merge($line, [
                    'order_id' => $order->id,
                ]));
            }

            Payment::query()->create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'payment_method' => $order->payment_method,
                'amount' => $order->total,
                'status' => Payment::STATUS_PENDING,
            ]);

            $this->cartService->clear($cart);

            return $order;
        });

        if ($order->payment_method === Order::PAYMENT_QR) {
            return redirect()
                ->route('orders.payment', $order)
                ->with('success', "Order {$order->order_number} placed! Please complete your QR payment below.");
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} placed successfully!");
    }
}
