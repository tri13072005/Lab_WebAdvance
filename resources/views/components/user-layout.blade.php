@props(['title' => 'Coffee, with a little more care', 'wide' => false])
<x-base-layout :page-title="$title">
    <div class="min-h-screen flex flex-col">
        <div class="bg-primary-800 text-white text-[11px] sm:text-xs tracking-wide">
            <div class="coffee-shell flex min-h-9 items-center justify-center text-center">
                <span>{{ __('Freshly brewed every day') }}</span>
                <span class="mx-2 text-white/40">·</span>
                <a href="{{ url('/#menu') }}" class="underline underline-offset-2 decoration-white/40 hover:decoration-white">{{ __('Explore the menu') }}</a>
            </div>
        </div>

        <header class="coffee-header sticky top-0 z-30">
            <div class="coffee-shell flex h-[76px] items-center justify-between gap-5">
                <x-logo />

                <nav class="hidden items-center gap-8 md:flex" aria-label="{{ __('Main navigation') }}">
                    <a class="text-sm text-surface-600 transition hover:text-primary-600" href="{{ url('/#menu') }}">{{ __('Menu') }}</a>
                    <a class="text-sm text-surface-600 transition hover:text-primary-600" href="{{ url('/#story') }}">{{ __('Our story') }}</a>
                    <a class="text-sm text-surface-600 transition hover:text-primary-600" href="{{ url('/#visit') }}">{{ __('Visit us') }}</a>
                </nav>

                <div class="flex items-center gap-2 sm:gap-4">
                    <a href="{{ url('/checkout') }}" class="relative grid h-10 w-10 place-items-center rounded-full text-surface-700 transition hover:bg-surface-100" aria-label="{{ __('Shopping cart') }}">
                        <x-icon icon="bag" class="h-5 w-5" />
                    </a>
                    <div x-data="{ accountOpen: false }" class="relative">
                        <button type="button" x-on:click="accountOpen = !accountOpen" x-on:click.outside="accountOpen = false" x-on:keydown.escape.window="accountOpen = false"
                            class="grid h-10 w-10 place-items-center rounded-full text-surface-700 transition hover:bg-surface-100 focus:outline-none focus:ring-2 focus:ring-primary-500"
                            aria-label="{{ __('Profile') }}" aria-haspopup="menu" x-bind:aria-expanded="accountOpen">
                            <x-icon icon="user" class="h-5 w-5" />
                        </button>
                        <div x-cloak x-show="accountOpen" x-transition class="absolute right-0 top-full z-40 mt-2 min-w-48 overflow-hidden rounded-xl border border-outline bg-surface py-1 shadow-xl"
                            role="menu" aria-label="{{ __('Profile') }}">
                            @auth
                                <a href="{{ route('profile.edit') }}" role="menuitem" class="block px-4 py-2.5 text-sm text-on-background transition hover:bg-surface-100">{{ __('Profile') }}</a>
                                <a href="{{ route('apiTokens.index') }}" role="menuitem" class="block px-4 py-2.5 text-sm text-on-background transition hover:bg-surface-100">{{ __('API tokens') }}</a>
                                <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm text-on-background transition hover:bg-surface-100">{{ __('Log out') }}</button>
                                </form>
                            @else
                                <a href="{{ \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login') }}" role="menuitem" class="block px-4 py-2.5 text-sm text-on-background transition hover:bg-surface-100">{{ __('Log in') }}</a>
                                <a href="{{ \Illuminate\Support\Facades\Route::has('register') ? route('register') : url('/register') }}" role="menuitem" class="block px-4 py-2.5 text-sm text-on-background transition hover:bg-surface-100">{{ __('Create an account') }}</a>
                            @endauth
                        </div>
                    </div>
                    <livewire:setting-dropdown />
                </div>
            </div>
            @isset($navigation)
                <div class="border-t border-outline/70">{{ $navigation }}</div>
            @endisset
        </header>

        <main class="flex-1 {{ $wide ? '' : 'coffee-shell' }} w-full">
            {{ $slot }}
        </main>

        <footer id="visit" class="mt-20 bg-primary-900 text-white">
            <div class="coffee-shell grid gap-10 py-12 md:grid-cols-[1.4fr_1fr_1fr] md:py-16">
                <div>
                    <x-logo variant="light" />
                    <p class="mt-4 max-w-sm text-sm leading-6 text-white/65">{{ __('Good coffee, good company, and a slower moment in the middle of your day.') }}</p>
                </div>
                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-[.18em] text-white/55">{{ __('Come by') }}</h2>
                    <p class="mt-4 text-sm leading-6">{{ __('18 Garden Lane') }}<br>{{ __('Bangkok, Thailand') }}</p>
                    <p class="mt-3 text-sm text-white/65">{{ __('Every day, 8 am – 6 pm') }}</p>
                </div>
                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-[.18em] text-white/55">{{ __('Stay in touch') }}</h2>
                    <a href="mailto:hello@coffeeandco.example" class="mt-4 inline-block text-sm underline decoration-white/35 underline-offset-4 hover:decoration-white">hello@coffeeandco.example</a>
                    <p class="mt-6 text-xs text-white/45">© {{ date('Y') }} Coffee & Co. {{ __('All rights reserved.') }}</p>
                </div>
            </div>
        </footer>
    </div>
    @isset($components)
        <x-slot name="components">{{ $components }}</x-slot>
    @endisset
</x-base-layout>
