@props(['categories' => []])
<nav class="coffee-shell coffee-scrollbar flex gap-7 overflow-x-auto py-3" aria-label="{{ __('Browse menu categories') }}"
     x-data="{ active: null, observer: null }"
     x-init="observer = new IntersectionObserver((entries) => entries.forEach((entry) => { if (entry.isIntersecting) active = entry.target.id }), { rootMargin: '-25% 0px -65% 0px' }); document.querySelectorAll('[id^=category-]').forEach((section) => observer.observe(section))"
     x-on:alpine:destroy="observer?.disconnect()">
    @foreach ($categories as $category)
        <a href="#category-{{ $category->id }}"
           class="coffee-nav-link shrink-0 border-b-2 border-transparent py-1 text-sm font-medium text-surface-500 transition hover:text-primary-600"
           :aria-current="active === 'category-{{ $category->id }}' ? 'true' : 'false'"
           @click.prevent="active = 'category-{{ $category->id }}'; document.getElementById('category-{{ $category->id }}')?.scrollIntoView({ behavior: 'smooth', block: 'start' })">
            {{ $category->name }}
        </a>
    @endforeach
</nav>
