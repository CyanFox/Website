<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark bg-neutral-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @vite('resources/css/app.css')
    @livewireStyles

    <link rel="icon" href="{{ asset('img/logo.svg') }}" type="image/svg+xml">

    <title>{{ $title ?? 'Page Title' }}</title>
</head>
<body class="min-h-screen flex flex-col">
<x-navbar/>

<main class="flex-1">
    {{ $slot }}
</main>

<x-footer/>

@livewireScripts
@vite('resources/js/app.js')
</body>
</html>
