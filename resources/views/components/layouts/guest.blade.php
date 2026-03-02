<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistema de Gestión de Capacitaciones') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    {{-- Fondo sin "nieve" y con scroll natural --}}
    <div
        class="min-h-screen w-full px-4 py-10"
        style="
            background:
                radial-gradient(circle at top, rgba(56,189,248,0.20), transparent 55%),
                radial-gradient(circle at bottom, rgba(15,23,42,1), #020617 60%);
            background-color:#020617;
        "
    >
        {{-- Importante: NO ponemos nada extra acá. Solo el slot --}}
        <div class="w-full flex justify-center">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
