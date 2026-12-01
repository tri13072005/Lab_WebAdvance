@props(['pageTitle' => null])
@php
    $theme = session('theme', 'auto');
    $resolvedTheme = $theme === 'auto' ? 'theme-light' : $theme;
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" class="{{ $resolvedTheme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#205f40">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>{{ $pageTitle ?: config('app.name', 'Coffee & Co.') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
    <script>window.coffeeTheme = @js($theme);</script>
</head>
<body class="min-h-screen bg-background text-on-background antialiased">
    {{ $slot }}
    @livewireScripts
    @stack('scripts')
    {{ $components ?? '' }}
</body>
</html>
