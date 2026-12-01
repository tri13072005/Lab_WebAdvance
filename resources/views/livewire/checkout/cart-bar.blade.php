<div x-data x-show="$wire.display" x-cloak x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
    class="fixed inset-x-0 bottom-0 z-40 border-t border-outline bg-surface/95 px-3 py-3 shadow-[0_-10px_40px_rgba(30,35,28,.12)] backdrop-blur-xl sm:px-6 sm:py-4">
    @if($cart && $display)
        <div class="mx-auto flex max-w-[1240px] flex-col gap-3 sm:flex-row sm:items-center">
            <div class="flex min-w-0 flex-1 items-center gap-3">
                <span class="hidden h-11 w-11 shrink-0 place-items-center rounded-full bg-primary-50 text-primary-700 sm:grid"><x-icon icon="bag" class="h-5 w-5" /></span>
                <ul class="coffee-scrollbar flex min-w-0 flex-1 gap-2 overflow-x-auto">
                    @foreach($cart->items as $item)
                        <li class="flex shrink-0 items-center gap-2 rounded-full border border-outline bg-surface px-3 py-2 text-xs text-on-surface-600">
                            <button type="button" class="font-medium hover:text-primary-700" onclick="Livewire.dispatch('USER_SELECT_PRODUCT_EVENT', { product_id: {{ $item->product_id }} })">
                                <span class="tabular-nums">{{ $item->quantity }}×</span> {{ $item->product->name }}
                            </button>
                            <button type="button" wire:click="removeCartItem({{ $item->product_id }})" aria-label="{{ __('Remove :product from cart', ['product' => $item->product->name]) }}" class="rounded-full p-0.5 text-surface-500 hover:bg-rose-50 hover:text-rose-700">
                                <x-icon icon="close" class="h-3.5 w-3.5" />
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="flex items-center justify-between gap-5 sm:justify-end">
                <div class="sm:hidden">
                    <p class="text-[10px] uppercase tracking-wide text-surface-500">{{ __('Subtotal') }}</p>
                    <p class="text-sm font-semibold text-on-background">{{ $cart->formatted_total_amount }}</p>
                </div>
                <x-button wire:click="checkout" icon="arrow">{{ __('Checkout') }} · {{ $cart->formatted_total_amount }}</x-button>
            </div>
        </div>
    @endif
</div>
