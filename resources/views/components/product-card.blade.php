@props(['product'])
<article class="coffee-menu-card group overflow-hidden rounded-2xl">
    <button type="button" class="block w-full text-left" aria-label="{{ __('Customize :product', ['product' => $product->name]) }}"
            onclick="Livewire.dispatch('USER_SELECT_PRODUCT_EVENT', { product_id: {{ $product->id }} })">
        <div class="coffee-photo relative aspect-[1.42] overflow-hidden">
            <img src="{{ $product->display_image_url }}" alt="{{ $product->name }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.045]"
                 onerror="this.style.display='none'">
            <span class="absolute bottom-3 right-3 grid h-10 w-10 place-items-center rounded-full bg-white text-primary-800 shadow-md transition group-hover:bg-primary-700 group-hover:text-white">
                <x-icon icon="plus" class="h-5 w-5" />
            </span>
        </div>
        <div class="p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <h3 class="coffee-display text-[23px] font-semibold leading-tight text-on-background">{{ $product->name }}</h3>
                <span class="shrink-0 pt-1 text-sm font-semibold text-primary-700">{{ $product->formatted_price }}</span>
            </div>
            <p class="mt-2 line-clamp-2 min-h-10 text-sm leading-5 text-surface-500">{{ $product->description }}</p>
        </div>
    </button>
</article>
