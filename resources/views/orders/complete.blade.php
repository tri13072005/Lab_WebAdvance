<x-user-layout :title="__('Order received')">
    <section class="mx-auto flex max-w-2xl flex-col items-center py-14 text-center sm:py-20">
        <span class="grid h-20 w-20 place-items-center rounded-full bg-primary-100 text-primary-700 ring-8 ring-primary-50"><x-icon icon="check" class="h-9 w-9" /></span>
        <p class="coffee-kicker mt-8 text-[10px] font-semibold text-primary-600">{{ __('Order received') }}</p>
        <h1 class="coffee-display mt-3 text-5xl font-semibold text-on-background sm:text-[64px]">{{ __('Thank you') }}!</h1>
        <p class="mt-4 text-sm leading-6 text-surface-600">{{ __('We are getting started on your order right away, and you will receive an order confirmation email shortly at') }} <span class="font-semibold text-on-background">{{ $order->email }}</span>.</p>

        <div class="mt-8 w-full rounded-2xl border border-outline bg-surface p-5 text-left sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Your order number is') }}</p>
                    <p class="mt-1 text-lg font-semibold text-primary-800">{{ $order->code }}</p>
                </div>
                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">{{ __(ucfirst($order->status)) }}</span>
            </div>
        </div>

        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <x-button :href="$order->getCheckoutConfirmationPath()">{{ __('View order confirmation') }}</x-button>
            <x-secondary-button type="button" onclick="window.location.href='{{ url('/') }}'">{{ __('Continue to shopping') }}</x-secondary-button>
        </div>
    </section>
</x-user-layout>
