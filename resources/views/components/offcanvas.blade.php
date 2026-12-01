@props(['title' => null, 'side' => 'right', 'width' => 'max-w-lg'])
<div x-data="{ open: false }"
    x-on:display-offcanvas.window="open = true"
    x-on:close-offcanvas.window="open = false"
    x-on:keydown.escape.window="open = false"
    x-show="open" x-cloak class="fixed inset-0 z-[60]" style="display:none" aria-modal="true" role="dialog" aria-labelledby="offcanvas-title">
    <button type="button" aria-label="{{ __('Close') }}" class="coffee-modal-backdrop absolute inset-0 h-full w-full cursor-default" x-on:click="open = false"></button>
    <aside x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="{{ $side === 'right' ? 'translate-x-full' : '-translate-x-full' }} opacity-0"
        x-transition:enter-end="translate-x-0 opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0 opacity-100"
        x-transition:leave-end="{{ $side === 'right' ? 'translate-x-full' : '-translate-x-full' }} opacity-0"
        class="absolute {{ $side === 'right' ? 'right-0' : 'left-0' }} top-0 flex h-full w-full {{ $width }} flex-col bg-surface shadow-2xl">
        <header class="flex items-center justify-between border-b border-outline px-5 py-4 sm:px-6">
            <h2 id="offcanvas-title" class="coffee-display text-2xl font-semibold text-on-background">{{ $title ?? '' }}</h2>
            <button type="button" x-on:click="open = false" aria-label="{{ __('Close') }}" class="rounded-full p-2 text-surface-500 transition hover:bg-surface-100 hover:text-on-background">
                <x-icon icon="close" class="h-5 w-5" />
            </button>
        </header>
        <div class="flex min-h-0 flex-1 flex-col justify-between overflow-y-auto p-5 sm:p-6">{{ $slot }}</div>
    </aside>
</div>
