<x-user-layout :title="__('Order confirmation')">
    <section class="mx-auto max-w-6xl py-8 sm:py-12">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="coffee-kicker text-[10px] font-semibold text-primary-600">{{ __('Order received') }}</p>
                <h1 class="coffee-display mt-2 text-5xl font-semibold text-on-background sm:text-[60px]">{{ __('Order confirmation') }}</h1>
            </div>
            <x-button :href="url('/')">{{ __('Continue to shopping') }}</x-button>
        </div>

        <div class="rounded-3xl border border-outline bg-surface p-5 coffee-soft-shadow sm:p-8 lg:p-10">
            <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr]">
                <div class="space-y-6 lg:border-r lg:border-outline lg:pr-8">
                    <h2 class="coffee-display text-4xl font-semibold uppercase text-on-background">{{ __('Invoice') }}</h2>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Order ID') }}</p>
                        <p class="mt-1 font-semibold text-on-background">{{ $order->code }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Issue date') }}</p>
                        <p class="mt-1 text-sm text-on-background">{{ $order->created_at->format('Y-m-d') }} <span class="text-surface-500">({{ $order->created_at->diffForHumans() }})</span></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Status') }}</p>
                        <span class="mt-2 inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-800">{{ __(ucfirst($order->status)) }}</span>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div><p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Full name') }}</p><p class="mt-1 text-sm text-on-background">{{ $order->full_name }}</p></div>
                    <div><p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Email address') }}</p><p class="mt-1 break-all text-sm text-on-background">{{ $order->email }}</p></div>
                    <div><p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Phone number') }}</p><p class="mt-1 text-sm text-on-background">{{ $order->phone_number }}</p></div>
                    <div><p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Shipping address') }}</p><p class="mt-1 text-sm text-on-background">{{ $order->shipping_address }}</p></div>
                    @if($order->notes)<div class="sm:col-span-2"><p class="text-[10px] font-semibold uppercase tracking-[.16em] text-surface-500">{{ __('Notes') }}</p><p class="mt-1 text-sm text-on-background">{{ $order->notes }}</p></div>@endif
                </div>
            </div>

            <div class="mt-10 overflow-x-auto rounded-xl border border-outline">
                <table class="w-full min-w-[650px] text-left">
                    <thead class="bg-surface-100 text-[10px] font-semibold uppercase tracking-[.12em] text-surface-600">
                        <tr>
                            <th scope="col" class="px-4 py-3">{{ __('Product name') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('Notes') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('Unit price incl. VAT') }}</th>
                            <th scope="col" class="px-4 py-3">{{ __('Quantity') }}</th>
                            <th scope="col" class="px-4 py-3 text-right">{{ __('Total') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline">
                        @foreach($order->cart->items as $item)
                            <tr class="text-sm text-on-background">
                                <th scope="row" class="px-4 py-4 font-medium">{{ $item->product->name }}</th>
                                <td class="px-4 py-4 text-surface-500">{{ $item->notes }}</td>
                                <td class="px-4 py-4">{{ $item->product->formatted_price }}</td>
                                <td class="px-4 py-4 tabular-nums">{{ $item->quantity }}</td>
                                <td class="px-4 py-4 text-right font-semibold">{{ $item->product->getFormattedTotalAmount($item->quantity) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="ml-auto mt-6 max-w-sm space-y-3 border-t border-outline pt-5">
                <div class="flex justify-between gap-4 text-sm"><span class="text-surface-600">{{ __('Subtotal') }}</span><span class="font-medium">{{ $order->cart->formatted_total_amount }}</span></div>
                <div class="flex justify-between gap-4 text-sm"><span class="text-surface-600">{{ __('Shipping Fee') }}</span><span class="font-medium text-primary-700">{{ __('Free') }}</span></div>
                <div class="flex justify-between gap-4 border-t border-outline pt-4"><span class="font-semibold">{{ __('Total') }}</span><span class="text-xl font-semibold text-primary-800">{{ $order->cart->formatted_total_amount }}</span></div>
            </div>
        </div>
    </section>
</x-user-layout>
