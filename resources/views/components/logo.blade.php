@props(['variant' => 'default'])
<a href="{{ url('/') }}" class="inline-flex items-center gap-3" aria-label="Coffee & Co. home">
    <span class="grid h-10 w-10 place-items-center rounded-full {{ $variant === 'light' ? 'bg-white/10 text-white' : 'bg-primary-100 text-primary-700' }}">
        <x-icon icon="coffee" class="h-[21px] w-[21px]" />
    </span>
    <span class="leading-none">
        <span class="coffee-display block text-[25px] font-semibold tracking-[-.045em] {{ $variant === 'light' ? 'text-white' : 'text-primary-900 coffee-logo-title-default' }}">Coffee <span class="font-medium">& Co.</span></span>
        <span class="mt-1 block text-[9px] font-semibold uppercase tracking-[.22em] {{ $variant === 'light' ? 'text-white/55' : 'text-surface-500 coffee-logo-tagline-default' }}">{{ __('Good things take time') }}</span>
    </span>
</a>
