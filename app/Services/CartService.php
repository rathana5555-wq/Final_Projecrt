<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Food;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CartService
{
    /**
     * Resolve the active cart for the current user or session, merging guest items on login.
     */
    public function resolveCart(Request $request, bool $createIfMissing = false): ?Cart
    {
        $sessionId = $request->session()->getId();
        $user = $request->user();

        if ($user !== null) {
            $userCart = Cart::query()->where('user_id', $user->id)->first();
            $guestCart = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $sessionId)
                ->first();

            if ($guestCart !== null) {
                if ($userCart === null) {
                    $guestCart->update([
                        'user_id' => $user->id,
                        'session_id' => $sessionId,
                    ]);

                    return $guestCart;
                }

                $this->mergeCarts($guestCart, $userCart);
            }

            if ($userCart === null && $createIfMissing) {
                $userCart = Cart::query()->create([
                    'user_id' => $user->id,
                    'session_id' => $sessionId,
                ]);
            }

            return $userCart;
        }

        $guestCart = Cart::query()
            ->whereNull('user_id')
            ->where('session_id', $sessionId)
            ->first();

        if ($guestCart === null && $createIfMissing) {
            $guestCart = Cart::query()->create([
                'session_id' => $sessionId,
            ]);
        }

        return $guestCart;
    }

    /**
     * Add a food item to the cart.
     */
    public function addItem(Request $request, Food $food, int $quantity = 1): Cart
    {
        $cart = $this->resolveCart($request, true);
        assert($cart !== null);

        $item = CartItem::query()
            ->where('cart_id', $cart->id)
            ->where('food_id', $food->id)
            ->first();

        if ($item !== null) {
            $item->update([
                'quantity' => min(99, $item->quantity + $quantity),
            ]);
        } else {
            CartItem::query()->create([
                'cart_id' => $cart->id,
                'food_id' => $food->id,
                'quantity' => min(99, max(1, $quantity)),
            ]);
        }

        return $cart;
    }

    /**
     * Get the cart items with food and restaurant loaded, along with server-calculated totals.
     *
     * @return array{
     *     cart: Cart|null,
     *     items: Collection<int, CartItem>,
     *     item_count: int,
     *     subtotal: float,
     *     delivery_fee: float,
     *     total: float,
     *     restaurant_id: int|null
     * }
     */
    public function summary(Request $request): array
    {
        $cart = $this->resolveCart($request);

        if ($cart === null) {
            return [
                'cart' => null,
                'items' => collect(),
                'item_count' => 0,
                'subtotal' => 0.0,
                'delivery_fee' => 0.0,
                'total' => 0.0,
                'restaurant_id' => null,
            ];
        }

        $items = $cart->items()
            ->with(['food.restaurant', 'food.category'])
            ->whereHas('food')
            ->get();

        if ($items->isEmpty()) {
            return [
                'cart' => $cart,
                'items' => collect(),
                'item_count' => 0,
                'subtotal' => 0.0,
                'delivery_fee' => 0.0,
                'total' => 0.0,
                'restaurant_id' => null,
            ];
        }

        $subtotal = 0.0;
        $itemCount = 0;
        $restaurantIds = [];
        $deliveryFees = [];

        foreach ($items as $item) {
            $food = $item->food;
            $lineSubtotal = (float) $food->price * $item->quantity;
            $subtotal += $lineSubtotal;
            $itemCount += $item->quantity;

            if ($food->restaurant !== null) {
                $restaurantIds[$food->restaurant_id] = $food->restaurant_id;
                $deliveryFees[] = (float) $food->restaurant->delivery_fee;
            }
        }

        $defaultFee = (float) (Setting::getValue('default_delivery_fee', '2.00') ?? '2.00');
        $deliveryFee = $deliveryFees !== [] ? max($deliveryFees) : $defaultFee;
        $restaurantId = count($restaurantIds) === 1 ? (int) array_key_first($restaurantIds) : null;

        return [
            'cart' => $cart,
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal' => round($subtotal, 2),
            'delivery_fee' => round($deliveryFee, 2),
            'total' => round($subtotal + $deliveryFee, 2),
            'restaurant_id' => $restaurantId,
        ];
    }

    /**
     * Get the total item count for the navbar cart badge.
     */
    public function count(Request $request): int
    {
        $cart = $this->resolveCart($request);

        if ($cart === null) {
            return 0;
        }

        return (int) $cart->items()->sum('quantity');
    }

    /**
     * Clear all items from the active cart.
     */
    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }

    private function mergeCarts(Cart $source, Cart $target): void
    {
        $sourceItems = $source->items()->get();

        foreach ($sourceItems as $sourceItem) {
            $existing = CartItem::query()
                ->where('cart_id', $target->id)
                ->where('food_id', $sourceItem->food_id)
                ->first();

            if ($existing !== null) {
                $existing->update([
                    'quantity' => min(99, $existing->quantity + $sourceItem->quantity),
                ]);
            } else {
                CartItem::query()->create([
                    'cart_id' => $target->id,
                    'food_id' => $sourceItem->food_id,
                    'quantity' => $sourceItem->quantity,
                ]);
            }
        }

        $source->delete();
    }
}
