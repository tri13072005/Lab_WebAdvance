<x-user-layout :title="__('Coffee, with a little more care')" :wide="true">
    <x-slot name="navigation">
        <x-navigation :categories="$categories" />
    </x-slot>

    <section class="coffee-shell pt-6 sm:pt-8">
        <div class="coffee-hero min-h-[440px] rounded-[26px] sm:min-h-[520px] sm:rounded-[32px]">
            <div class="relative z-10 flex min-h-[440px] items-center px-6 py-12 sm:min-h-[520px] sm:px-12 lg:px-16">
                <div class="max-w-xl">
                    <p class="coffee-kicker text-[10px] font-semibold text-[#e1bb84] sm:text-xs">{{ __('Small batch · slow mornings · good company') }}</p>
                    <h1 class="coffee-display mt-5 max-w-[600px] text-[54px] font-medium leading-[.92] sm:text-[76px] lg:text-[88px]">{{ __('A little pause,') }}<br><span class="italic text-[#e6c99e]">{{ __('beautifully brewed.') }}</span></h1>
                    <p class="mt-6 max-w-md text-sm leading-6 text-white/75 sm:text-base sm:leading-7">{{ __('Thoughtful coffee and something warm from the oven. Find your favorite, then make a moment of it.') }}</p>
                    <div class="mt-8 flex flex-wrap items-center gap-5">
                        <a href="#menu" class="inline-flex min-h-12 items-center gap-3 rounded-full bg-[#f1e6d1] px-6 text-sm font-semibold text-primary-900 transition hover:bg-white">
                            {{ __('Browse the menu') }} <x-icon icon="arrow" class="h-4 w-4" />
                        </a>
                        <span class="text-xs text-white/65">{{ __('Roasted in small batches, served with care.') }}</span>
                    </div>
                </div>
            </div>
            <div class="absolute bottom-7 right-8 z-10 hidden items-center gap-2 text-[10px] font-semibold uppercase tracking-[.2em] text-white/60 lg:flex">
                <span class="h-px w-10 bg-white/40"></span>{{ __('Find your good moment') }}
            </div>
        </div>
    </section>

    <section id="story" class="coffee-shell grid gap-8 py-14 sm:grid-cols-[.9fr_1.1fr] sm:items-end sm:py-20">
        <div>
            <p class="coffee-kicker text-[10px] font-semibold text-primary-600">{{ __('A neighborhood kind of coffee') }}</p>
            <h2 class="coffee-display mt-3 max-w-md text-4xl font-semibold leading-[1.04] text-on-background sm:text-[54px]">{{ __('Made for the moments in between.') }}</h2>
        </div>
        <div class="max-w-xl sm:justify-self-end">
            <p class="text-sm leading-7 text-surface-600 sm:text-base">{{ __('We believe the best coffee is never in a hurry. We source with care, keep our menu simple, and make room for the everyday rituals that bring us together.') }}</p>
            <div class="mt-6 flex items-center gap-3 text-sm font-semibold text-primary-700"><span class="h-px w-10 bg-primary-500"></span>{{ __('Your local cup, thoughtfully made') }}</div>
        </div>
    </section>

    <section id="menu" class="coffee-shell scroll-mt-36 pb-4">
        <div class="flex flex-col justify-between gap-3 border-b border-outline pb-5 sm:flex-row sm:items-end">
            <div>
                <p class="coffee-kicker text-[10px] font-semibold text-primary-600">{{ __('A few good things') }}</p>
                <h2 class="coffee-display mt-2 text-5xl font-semibold text-on-background sm:text-[64px]">{{ __('The menu') }}</h2>
            </div>
            <p class="max-w-sm text-sm leading-6 text-surface-500">{{ __('From the first cup of the day to that little something sweet.') }}</p>
        </div>

        @forelse ($categories as $category)
            <x-product-grids :category="$category" :products="$category->products" />
        @empty
            <div class="my-8 rounded-2xl border border-dashed border-outline bg-surface px-6 py-14 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-primary-50 text-primary-700"><x-icon icon="coffee" class="h-6 w-6" /></span>
                <h3 class="coffee-display mt-4 text-2xl font-semibold">{{ __('The menu is being prepared.') }}</h3>
                <p class="mt-2 text-sm text-surface-500">{{ __('Check back soon for our current favorites.') }}</p>
            </div>
        @endforelse
    </section>

    <section class="coffee-shell pb-10 pt-4">
        <div class="coffee-story-panel grid overflow-hidden rounded-[24px] sm:grid-cols-[1.1fr_.9fr]">
            <div class="flex flex-col justify-center px-6 py-10 sm:px-10 sm:py-12">
                <p class="coffee-kicker text-[10px] font-semibold text-primary-700">{{ __('Come as you are') }}</p>
                <h2 class="coffee-display mt-3 text-4xl font-semibold leading-[1.02] text-on-background sm:text-[50px]">{{ __('Your table is waiting.') }}</h2>
                <p class="mt-4 max-w-md text-sm leading-6 text-surface-600">{{ __('A familiar corner, a fresh cup, and a little room to breathe. We would love to see you.') }}</p>
                <a href="#visit" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-primary-700">{{ __('Find the cafe') }} <x-icon icon="arrow" class="h-4 w-4" /></a>
            </div>
            <div class="coffee-photo min-h-56 sm:min-h-[330px]">
                <img src="https://images.unsplash.com/photo-1445116572660-236099ec97a0?auto=format&fit=crop&w=1200&q=85" alt="{{ __('A welcoming neighborhood coffee shop') }}" loading="lazy" class="h-full w-full object-cover" onerror="this.style.display='none'">
            </div>
        </div>
    </section>

    <x-slot name="components">
        <livewire:checkout.cart-bar />
        <livewire:checkout.add-cart-item-popup />
    </x-slot>
</x-user-layout>
