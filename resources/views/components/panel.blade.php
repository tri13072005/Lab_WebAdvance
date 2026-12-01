@props(['header' => null, 'subHeader' => null, 'icon' => null, 'action' => null])
<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-2xl border border-outline bg-surface coffee-soft-shadow']) }}>
    @if($header || $subHeader || $icon || isset($heading))
        <header class="flex items-start justify-between gap-4 border-b border-outline px-5 py-4 sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                @if($icon)<span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-full bg-primary-50 text-primary-700"><x-icon :icon="$icon" class="h-[18px] w-[18px]" /></span>@endif
                <div>
                    @if(isset($heading))<h2 class="text-base font-semibold text-on-background">{{ $heading }}</h2>
                    @elseif($header)<h2 class="text-base font-semibold text-on-background">{{ $header }}</h2>@endif
                    @if(isset($subheading))<p class="mt-1 text-sm leading-5 text-surface-500">{{ $subheading }}</p>
                    @elseif($subHeader)<p class="mt-1 text-sm leading-5 text-surface-500">{{ $subHeader }}</p>@endif
                </div>
            </div>
            @if($action){{ $action }}@endif
        </header>
    @endif
    <div class="p-5 sm:p-6">{{ $slot }}</div>
</section>
