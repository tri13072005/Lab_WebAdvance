@props(['name' => null, 'label' => null, 'hint' => null])
<div class="w-full">
    @if($label)<label @if($name) for="{{ $name }}" @endif class="mb-1.5 block text-sm font-medium text-surface-700">{{ $label }}</label>@endif
    <select @if($name) id="{{ $name }}" name="{{ $name }}" @endif
        {{ $attributes->except(['label', 'hint'])->merge(['class' => 'coffee-input']) }}>{{ $slot }}</select>
    @if($hint)<p class="mt-1.5 text-xs text-surface-500">{{ $hint }}</p>@endif
    @if($name) @error($name)<p class="mt-1.5 text-xs font-medium text-rose-700">{{ $message }}</p>@enderror @endif
</div>
