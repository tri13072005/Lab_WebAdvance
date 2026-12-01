@props(['name' => null, 'label' => null, 'value' => 1, 'checked' => false])
@php($errorKey = $name ?? $attributes->get('wire:model') ?? $attributes->get('wire:model.live') ?? $attributes->get('wire:model.blur'))
@php($inputId = $attributes->get('id') ?? $name ?? ('checkbox-'.\Illuminate\Support\Str::uuid()))
<div class="flex items-start gap-2.5">
    <input type="checkbox" id="{{ $inputId }}" @if($name) name="{{ $name }}" @endif value="{{ $value }}"
        @checked($checked || ($name && old($name)))
        {{ $attributes->except(['label', 'value', 'checked'])->merge(['class' => 'mt-0.5 h-4 w-4 rounded border-outline bg-surface text-primary-700 focus:ring-primary-500']) }}>
    @if($label)
        <label for="{{ $inputId }}" class="text-sm leading-5 text-surface-700">{{ $label }}</label>
    @endif
</div>
@if($errorKey)
    @error($errorKey)<p class="mt-1 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror
@endif
