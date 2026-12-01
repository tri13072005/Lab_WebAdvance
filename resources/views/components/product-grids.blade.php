@props(['category', 'products'])
<section id="category-{{ $category->id }}" class="scroll-mt-32 py-8 sm:py-11">
    <div class="mb-5 flex items-end justify-between gap-4">
        <div>
            <p class="coffee-kicker text-[10px] font-semibold text-primary-600">{{ __('Made with care') }}</p>
            <h2 class="coffee-display mt-1 text-4xl font-semibold text-on-background sm:text-[46px]">{{ $category->name }}</h2>
        </div>
        <span class="hidden pb-2 text-xs text-surface-500 sm:block">{{ __('Freshly prepared, every day') }}</span>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:gap-5">
        @forelse ($products as $product)
            <x-product-card :product="$product" />
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-outline p-8 text-center text-sm text-surface-500">{{ __('More favorites are coming soon.') }}</p>
        @endforelse
    </div>
</section>
