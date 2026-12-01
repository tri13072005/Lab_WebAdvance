@props(['name' => null, 'label' => null, 'type' => 'text', 'value' => null, 'hint' => null])
@php($errorKey = $name ?? $attributes->get('wire:model') ?? $attributes->get('wire:model.live') ?? $attributes->get('wire:model.blur'))
<div class="w-full">
    @if($label)
        <label @if($name) for="{{ $name }}" @endif class="mb-1.5 block text-sm font-medium text-surface-700">{{ $label }}</label>
    @endif
    <input @if($name) id="{{ $name }}" name="{{ $name }}" @endif type="{{ $type }}"
        @if($value !== null) value="{{ $value }}" @elseif($name) value="{{ old($name) }}" @endif
        {{ $attributes->except(['label', 'type', 'value', 'hint'])->merge(['class' => 'coffee-input '.($errorKey && $errors->has($errorKey) ? 'is-invalid' : '')]) }}>
    @if($hint)<p class="mt-1.5 text-xs text-surface-500">{{ $hint }}</p>@endif
    @if($errorKey)
        @error($errorKey)<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
    @endif
</div>
