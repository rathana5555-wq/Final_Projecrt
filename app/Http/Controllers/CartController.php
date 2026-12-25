<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Food;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(public CartService $cartService) {}

    /**
     * Show the shopping cart page.
     */
    public function index(Request $request): View
    {
        $summary = $this->cartService->summary($request);

        return view('cart.index', $summary);
    }

    /**
     * Add a food item to the cart.
     */
    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'food_id' => ['required', 'integer', 'exists:foods,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $food = Food::query()->findOrFail((int) $validated['food_id']);

        if (! $food->is_available) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sorry, this food item is currently unavailable.',
                ], 422);
            }

            return back()->with('error', 'Sorry, this food item is currently unavailable.');
        }

        $quantity = (int) ($validated['quantity'] ?? 1);
        $this->cartService->addItem($request, $food, $quantity);
        $summary = $this->cartService->summary($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$food->name} added to your cart.",
                'item_count' => $summary['item_count'],
                'subtotal' => number_format($summary['subtotal'], 2),
                'delivery_fee' => number_format($summary['delivery_fee'], 2),
                'total' => number_format($summary['total'], 2),
            ]);
        }

        return back()->with('success', "{$food->name} added to your cart.");
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        $cart = $this->cartService->resolveCart($request);
        abort_if($cart === null || $cartItem->cart_id !== $cart->id, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $cartItem->update([
            'quantity' => (int) $validated['quantity'],
        ]);

        $summary = $this->cartService->summary($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cart updated.',
                'item_count' => $summary['item_count'],
                'item_subtotal' => number_format((float) $cartItem->food->price * $cartItem->quantity, 2),
                'subtotal' => number_format($summary['subtotal'], 2),
                'delivery_fee' => number_format($summary['delivery_fee'], 2),
                'total' => number_format($summary['total'], 2),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Cart quantity updated.');
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        $cart = $this->cartService->resolveCart($request);
        abort_if($cart === null || $cartItem->cart_id !== $cart->id, 403);

        $cartItem->delete();
        $summary = $this->cartService->summary($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item removed from cart.',
                'item_count' => $summary['item_count'],
                'subtotal' => number_format($summary['subtotal'], 2),
                'delivery_fee' => number_format($summary['delivery_fee'], 2),
                'total' => number_format($summary['total'], 2),
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    /**
     * Clear all items from the cart.
     */
    public function clear(Request $request): RedirectResponse
    {
        $cart = $this->cartService->resolveCart($request);

        if ($cart !== null) {
            $this->cartService->clear($cart);
        }

        return redirect()->route('cart.index')->with('success', 'Your cart has been cleared.');
    }
}
