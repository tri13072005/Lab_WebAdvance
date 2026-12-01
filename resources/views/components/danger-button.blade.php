@props(['type' => 'button'])
<button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-rose-700 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-800 focus:outline-none focus:ring-2 focus:ring-rose-400 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50']) }}>
    {{ $slot }}
</button>
