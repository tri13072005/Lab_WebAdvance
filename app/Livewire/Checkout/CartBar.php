<?php

namespace App\Livewire\Checkout;

use App\Events\LivewireEvent;
use App\Models\Cart;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBar extends Component
{
    public ?Cart $cart = null;

    public bool $display = false;

    public function mount(): void
    {
        $this->loadingCartData();
    }

    #[On(LivewireEvent::CART_UPDATED)]
    public function loadingCartData(): void
    {
        $this->cart = app(CartService::class)->getCart()->load('items.product');
        $this->display = $this->cart->items->isNotEmpty();
    }

    public function removeCartItem(int $productId): void
    {
        app(CartService::class)->removeCartItem($productId);
        $this->loadingCartData();
    }

    public function checkout(): mixed
    {
        return redirect()->route('checkout.index');
    }

    public function render(): View
    {
        return view('livewire.checkout.cart-bar');
    }
}
