<x-user-layout :title="__('Checkout')">
    <section class="mx-auto max-w-6xl py-8 sm:py-12">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="coffee-kicker text-[10px] font-semibold text-primary-600">{{ __('Almost yours') }}</p>
                <h1 class="coffee-display mt-2 text-5xl font-semibold text-on-background sm:text-[60px]">{{ __('Checkout') }}</h1>
            </div>
            <a href="{{ url('/') }}#menu" class="inline-flex items-center gap-2 text-sm font-medium text-surface-600 transition hover:text-primary-700"><x-icon icon="arrow" class="h-4 w-4 rotate-180" /> {{ __('Continue to shopping') }}</a>
        </div>

        @if($cart->items->isEmpty())
            <x-panel class="text-center">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-primary-50 text-primary-700"><x-icon icon="bag" class="h-6 w-6" /></span>
                <h2 class="coffee-display mt-4 text-3xl font-semibold text-on-background">{{ __('Your bag is waiting.') }}</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-surface-500">{{ __('Choose something lovely from the menu, then come back here to place your order.') }}</p>
                <x-button :href="url('/#menu')" class="mt-6">{{ __('Explore the menu') }}</x-button>
            </x-panel>
        @else
            <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-5 lg:grid-cols-[1.15fr_.85fr] lg:items-start">
                @csrf
                <div class="space-y-5">
                    <x-panel :header="__('Shipping address')" :sub-header="__('Where should we bring your order?')" icon="info">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-text-input name="full_name" :label="__('Your name')" :value="old('full_name')" :placeholder="__('Please enter your name')" autocomplete="name" required />
                            <x-text-input name="phone_number" type="tel" :label="__('Phone number')" :value="old('phone_number')" :placeholder="__('Please enter your phone number')" autocomplete="tel" required />
                            <div class="sm:col-span-2">
                                <x-text-input name="email" type="email" :label="__('Your email')" :value="old('email')" :placeholder="__('Please enter your email')" autocomplete="email" required />
                            </div>
                            <div class="sm:col-span-2">
                                <x-text-input name="shipping_address" :label="__('Shipping address')" :value="old('shipping_address')" :placeholder="__('Please enter your address')" autocomplete="street-address" required />
                            </div>
                            <div class="sm:col-span-2">
                                <x-text-input name="notes" :label="__('Notes')" :value="old('notes')" :placeholder="__('Please enter your note if any')" />
                            </div>
                        </div>
                    </x-panel>

                    <x-panel :header="__('Cart Items')" :sub-header="__('A quick look at what you have chosen.')" icon="bag">
                        <ul class="divide-y divide-outline">
                            @foreach($cart->items as $item)
                                <li class="flex items-center gap-4 py-4 first:pt-0 last:pb-0">
                                    <img src="{{ $item->product->display_image_url }}" alt="{{ $item->product->name }}" class="coffee-photo h-[68px] w-[68px] shrink-0 rounded-xl object-cover" onerror="this.style.display='none'">
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-sm font-semibold text-on-background">{{ $item->quantity }}× {{ $item->product->name }}</h3>
                                        @if($item->notes)<p class="mt-1 truncate text-xs text-surface-500">{{ $item->notes }}</p>@endif
                                    </div>
                                    <span class="shrink-0 text-sm font-semibold text-surface-700">{{ $item->product->getFormattedTotalAmount($item->quantity) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </x-panel>
                </div>

                <aside class="lg:sticky lg:top-28">
                    <x-panel :header="__('Payments')" :sub-header="__('Your order summary')" icon="bag">
                        <x-text-input name="coupon_code" :label="__('Coupon')" :value="old('coupon_code')" :placeholder="__('Please enter coupon code if any')" />

                        <ul class="mt-6 space-y-4 border-t border-outline pt-5 text-sm">
                            <li class="flex items-center justify-between gap-4"><span class="text-surface-600">{{ __('Subtotal') }}</span><span class="font-semibold text-on-background">{{ $cart->formatted_total_amount }}</span></li>
                            <li class="flex items-center justify-between gap-4"><span class="text-surface-600">{{ __('Shipping Fee') }}</span><span class="font-medium text-primary-700">{{ __('Free') }}</span></li>
                            <li class="flex items-center justify-between gap-4 border-t border-outline pt-4"><span class="font-semibold text-on-background">{{ __('Total') }}</span><span class="text-xl font-semibold text-primary-800">{{ $cart->formatted_total_amount }}</span></li>
                        </ul>

                        @error('cart')<p class="mt-4 text-sm font-medium text-rose-700">{{ $message }}</p>@enderror
                        <x-button class="mt-6 w-full" type="submit" icon="arrow" wire:loading.attr="disabled">{{ __('Send Order') }}</x-button>
                        <p class="mt-3 text-center text-[11px] leading-5 text-surface-500">{{ __('Your details are only used to fulfill this order.') }}</p>
                    </x-panel>
                </aside>
            </form>
        @endif
    </section>
</x-user-layout>
