<div class="relative" x-data="{
    open: false,
    selectedTheme: $wire.entangle('theme'),
    selectedLocale: $wire.entangle('locale'),
    setLocale(locale) {
        $wire.setLocale(locale).then(() => window.location.reload())
    }
}" x-on:keydown.escape.window="open = false" x-on:click.outside="open = false">
    <button type="button" @click="open = !open" :aria-expanded="open" aria-label="{{ __('Preferences') }}"
        class="grid h-10 w-10 place-items-center rounded-full text-surface-700 transition hover:bg-surface-100 hover:text-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-400">
        <x-icon icon="settings" class="h-[19px] w-[19px]" />
    </button>

    <div x-cloak x-show="open" x-transition.origin.top.right style="display:none"
        class="absolute right-0 top-[calc(100%+12px)] z-50 w-[min(19rem,calc(100vw-2rem))] rounded-2xl border border-outline bg-surface p-2 shadow-xl">
        <div class="px-3 pb-2 pt-3">
            <p class="text-[10px] font-semibold uppercase tracking-[.18em] text-surface-500">{{ __('Appearance') }}</p>
            <p class="mt-1 text-xs text-surface-500">{{ __('Make this space feel like yours.') }}</p>
        </div>
        <div class="grid grid-cols-3 gap-1 rounded-xl bg-surface-100 p-1">
            <button type="button" @click="$wire.setTheme('theme-light')"
                :class="selectedTheme === 'theme-light' ? 'bg-surface text-primary-700 shadow-sm' : 'text-surface-600 hover:text-on-background'"
                class="flex flex-col items-center gap-1 rounded-lg py-2 text-[11px] font-medium transition">
                <x-icon icon="sun" class="h-4 w-4" />{{ __('Light') }}
            </button>
            <button type="button" @click="$wire.setTheme('theme-dark')"
                :class="selectedTheme === 'theme-dark' ? 'bg-surface text-primary-700 shadow-sm' : 'text-surface-600 hover:text-on-background'"
                class="flex flex-col items-center gap-1 rounded-lg py-2 text-[11px] font-medium transition">
                <x-icon icon="moon" class="h-4 w-4" />{{ __('Dark') }}
            </button>
            <button type="button" @click="$wire.setTheme('auto')"
                :class="selectedTheme === 'auto' ? 'bg-surface text-primary-700 shadow-sm' : 'text-surface-600 hover:text-on-background'"
                class="flex flex-col items-center gap-1 rounded-lg py-2 text-[11px] font-medium transition">
                <x-icon icon="system" class="h-4 w-4" />{{ __('System') }}
            </button>
        </div>

        <div class="px-3 pb-2 pt-5">
            <p class="text-[10px] font-semibold uppercase tracking-[.18em] text-surface-500">{{ __('Language') }}</p>
        </div>
        <div class="space-y-1 pb-1">
            <button type="button" @click="setLocale('en')"
                :class="selectedLocale === 'en' ? 'bg-primary-50 text-primary-800' : 'text-surface-700 hover:bg-surface-100'"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition">
                <span class="fi fi-gb rounded-sm"></span><span>{{ __('English') }}</span><span x-show="selectedLocale === 'en'" class="ml-auto"><x-icon icon="check" class="h-4 w-4" /></span>
            </button>
            <button type="button" @click="setLocale('vi')"
                :class="selectedLocale === 'vi' ? 'bg-primary-50 text-primary-800' : 'text-surface-700 hover:bg-surface-100'"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition">
                <span class="fi fi-vn rounded-sm"></span><span>{{ __('Vietnamese') }}</span><span x-show="selectedLocale === 'vi'" class="ml-auto"><x-icon icon="check" class="h-4 w-4" /></span>
            </button>
            <button type="button" @click="setLocale('ja')"
                :class="selectedLocale === 'ja' ? 'bg-primary-50 text-primary-800' : 'text-surface-700 hover:bg-surface-100'"
                class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left text-sm transition">
                <span class="fi fi-jp rounded-sm"></span><span>{{ __('Japanese') }}</span><span x-show="selectedLocale === 'ja'" class="ml-auto"><x-icon icon="check" class="h-4 w-4" /></span>
            </button>
        </div>
    </div>
</div>
