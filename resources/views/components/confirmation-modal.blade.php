@props(['name', 'maxWidth' => 'md'])

<x-dialog-modal :name="$name" :maxWidth="$maxWidth" {{ $attributes }}>
    <x-slot:title>
        <div class="flex items-start gap-3">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700" aria-hidden="true">!</span>
            <span>{{ $title }}</span>
        </div>
    </x-slot:title>

    <x-slot:content>{{ $content }}</x-slot:content>
    <x-slot:footer>{{ $footer }}</x-slot:footer>
</x-dialog-modal>
