<x-offcanvas :title="$product?->name" width="max-w-xl">
    @if($product)
        <div class="flex h-full flex-col justify-between gap-7">
            <div class="space-y-5">
                <div class="coffee-photo overflow-hidden rounded-2xl">
                    <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}" class="h-64 w-full object-cover sm:h-72" onerror="this.style.display='none'">
                </div>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="coffee-kicker text-[10px] font-semibold text-primary-600">{{ $product->category?->name }}</p>
                        <h2 class="coffee-display mt-1 text-3xl font-semibold text-on-background">{{ $product->name }}</h2>
                    </div>
                    <span class="pt-1 text-base font-semibold text-primary-700">{{ $product->formatted_price }}</span>
                </div>
                <p class="text-sm leading-6 text-surface-600">{{ $product->description }}</p>
            </div>

            <div class="space-y-5 border-t border-outline pt-5">
                <x-text-input label="{{ __('Special instructions') }}" wire:model="notes" :placeholder="__('Ex. Oat milk, please')" />
                <div class="flex items-center gap-4">
                    <div class="flex h-12 items-center rounded-full border border-outline bg-surface-50 px-2">
                        <button type="button" wire:click="decrement" class="grid h-9 w-9 place-items-center rounded-full text-surface-700 hover:bg-surface-200" aria-label="{{ __('Decrease quantity') }}"><x-icon icon="minus" class="h-4 w-4" /></button>
                        <span class="w-9 text-center text-sm font-semibold tabular-nums">{{ $quantity }}</span>
                        <button type="button" wire:click="increment" class="grid h-9 w-9 place-items-center rounded-full text-surface-700 hover:bg-surface-200" aria-label="{{ __('Increase quantity') }}"><x-icon icon="plus" class="h-4 w-4" /></button>
                    </div>
                    <x-button class="grow" wire:click="addCartItem" wire:loading.attr="disabled" icon="bag">
                        <span wire:loading.remove wire:target="addCartItem">{{ __('Add to cart') }} · {{ $product->getFormattedTotalAmount($quantity) }}</span>
                        <span wire:loading wire:target="addCartItem">{{ __('Adding…') }}</span>
                    </x-button>
                </div>
            </div>
        </div>
    @endif
</x-offcanvas>
