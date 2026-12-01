<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function addCartItem(array $item): bool
    {
        $cart = $this->getCart();
        $productId = (int) ($item['product_id'] ?? 0);

        abort_if($productId < 1, 422, 'A product is required to update the cart.');

        $cartItem = $cart->items()->firstOrNew(['product_id' => $productId]);
        $cartItem->quantity = max(CartItem::MIN_QUANTITY, (int) ($item['quantity'] ?? CartItem::MIN_QUANTITY));
        $cartItem->notes = $item['notes'] ?? null;
        $cartItem->save();

        return true;
    }

    public function removeCartItem(int|string $productId): bool
    {
        $cartItem = $this->getCartItem($productId);

        if (! $cartItem) {
            return false;
        }

        return (bool) $cartItem->delete();
    }

    public function getCartItem(int|string $productId): ?CartItem
    {
        return $this->getCart()->items()->where('product_id', $productId)->first();
    }

    public function getCart(): Cart
    {
        $query = Cart::query()
            ->where('user_id', UserService::getUserIdFromSession())
            ->doesntHave('order')
            ->with('items.product')
            ->latest('id');

        if (DB::transactionLevel() > 0) {
            $query->lockForUpdate();
        }

        $cart = $query->first();

        if (! $cart) {
            $cart = new Cart;
            $cart->user_id = UserService::getUserIdFromSession();
            $cart->save();
        }

        return $cart->loadMissing('items.product');
    }
}
