@props(['name', 'maxWidth' => '2xl', 'show' => false])

<div
    x-data
    x-on:open-modal.window="if (typeof $event.detail === 'object' && $event.detail?.name === '{{ $name }}') $dispatch('open-modal', '{{ $name }}')"
    x-on:close-modal.window="if (typeof $event.detail === 'object' && $event.detail?.name === '{{ $name }}') $dispatch('close-modal', '{{ $name }}')"
    x-init="if (@js((bool) $show)) $nextTick(() => $dispatch('open-modal', '{{ $name }}'))"
>
    <x-modal :id="$name" :maxWidth="$maxWidth" {{ $attributes }}>
        <x-slot:title>{{ $title }}</x-slot:title>
        <div class="text-sm text-on-surface-500">{{ $content }}</div>
        <x-slot:footer>{{ $footer }}</x-slot:footer>
    </x-modal>
</div>
