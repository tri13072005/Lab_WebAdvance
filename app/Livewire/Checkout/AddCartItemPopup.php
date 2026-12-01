<?php

namespace App\Livewire\Checkout;

use App\Events\BrowserEvent;
use App\Events\LivewireEvent;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class AddCartItemPopup extends Component
{
    public ?int $productId = null;

    public int $quantity = 1;

    public string $notes = '';

    #[On(LivewireEvent::USER_SELECT_PRODUCT)]
    public function displayAddCartItem(int $product_id): void
    {
        $product = Product::query()->findOrFail($product_id);

        $this->resetValidation();
        $this->productId = $product->id;
        $this->quantity = 1;
        $this->notes = '';

        if ($cartItem = app(CartService::class)->getCartItem($product->id)) {
            $this->quantity = max(1, min(99, $cartItem->quantity));
            $this->notes = $cartItem->notes ?? '';
        }

        $this->dispatch(BrowserEvent::DISPLAY_OFFCANVAS);
    }

    public function increment(): void
    {
        $this->quantity = min(99, $this->quantity + 1);
    }

    public function decrement(): void
    {
        $this->quantity = max(1, $this->quantity - 1);
    }

    public function addCartItem(): void
    {
        $validated = $this->validate([
            'productId' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        app(CartService::class)->addCartItem([
            'product_id' => $validated['productId'],
            'quantity' => $validated['quantity'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->dispatch(LivewireEvent::CART_UPDATED);
        $this->dispatch(BrowserEvent::CLOSE_OFFCANVAS);
    }

    public function render(): View
    {
        $product = $this->productId ? Product::query()->find($this->productId) : null;

        return view('livewire.checkout.add-cart-item-popup', compact('product'));
    }
}
