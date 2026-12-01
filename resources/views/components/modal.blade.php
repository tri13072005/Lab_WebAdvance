@props(['id', 'maxWidth' => '2xl'])
@php($widths = ['sm' => 'sm:max-w-sm', 'md' => 'sm:max-w-md', 'lg' => 'sm:max-w-lg', 'xl' => 'sm:max-w-xl', '2xl' => 'sm:max-w-2xl', '3xl' => 'sm:max-w-3xl', '4xl' => 'sm:max-w-4xl'])
<div id="{{ $id }}" x-data="{ open: false, show() { this.open = true; document.body.classList.add('overflow-hidden') }, hide() { this.open = false; document.body.classList.remove('overflow-hidden') } }"
    x-on:open-modal.window="if ($event.detail === '{{ $id }}' || $event.detail?.id === '{{ $id }}' || $event.detail?.name === '{{ $id }}') show()"
    x-on:close-modal.window="if (!$event.detail || $event.detail === '{{ $id }}' || $event.detail?.id === '{{ $id }}' || $event.detail?.name === '{{ $id }}') hide()"
    x-on:keydown.escape.window="hide()" x-show="open" x-cloak class="fixed inset-0 z-[70] overflow-y-auto px-4 py-6 sm:px-0"
    style="display:none" aria-modal="true" role="dialog" @if(isset($title)) aria-labelledby="{{ $id }}-title" @endif>
    <div class="coffee-modal-backdrop fixed inset-0" x-on:click="hide()" x-show="open" x-transition.opacity></div>
    <div class="relative mx-auto w-full {{ $widths[$maxWidth] ?? $widths['2xl'] }}" x-show="open" x-transition
        x-on:click.stop>
        <div class="overflow-hidden rounded-2xl bg-surface shadow-2xl ring-1 ring-black/10">
            @isset($title)<div class="flex items-center justify-between border-b border-outline px-5 py-4 sm:px-6"><h2 id="{{ $id }}-title" class="text-base font-semibold text-on-background">{{ $title }}</h2><button type="button" class="rounded-full p-2 text-surface-500 hover:bg-surface-100" x-on:click="hide()" aria-label="{{ __('Close') }}"><x-icon icon="close" class="h-5 w-5" /></button></div>@endisset
            <div class="p-5 sm:p-6">@isset($content){{ $content }}@else{{ $slot }}@endisset</div>
            @isset($footer)<div class="flex flex-wrap justify-end gap-2 border-t border-outline bg-surface-50 px-5 py-4 sm:px-6">{{ $footer }}</div>@endisset
        </div>
    </div>
</div>
