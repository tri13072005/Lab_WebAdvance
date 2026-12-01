@props(['href' => null, 'type' => 'button', 'target' => null, 'icon' => null])
@php($buttonClass = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-primary-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-800 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50')
@if ($href)
    <a href="{{ $href }}" @if($target) target="{{ $target }}" @endif {{ $attributes->merge(['class' => $buttonClass]) }}>
        @if($icon)<x-icon :icon="$icon" class="h-4 w-4" />@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $buttonClass]) }}>
        @if($icon)<x-icon :icon="$icon" class="h-4 w-4" />@endif
        {{ $slot }}
    </button>
@endif
