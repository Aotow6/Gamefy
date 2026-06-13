<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg viewBox='0 0 20 14' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath fill='%23e8d000' d='M3 1h14v1h2v6h-1v2h-1v2h-3v1H6v-1H3v-2H2V9H1V2h2V1z'/%3E%3Cpath fill='%2323252b' d='M3 2h14v6h-1v2h-1v1h-2v-1H7v1H5V9H4V8H3V2z'/%3E%3Cpath fill='%23a8a5a0' d='M6 4h2v1h1v2H8v1H6V7H5V5h1V4z'/%3E%3Crect x='13' y='6' width='2' height='2' fill='%23e8d000'/%3E%3Crect x='15' y='4' width='2' height='2' fill='%23e04040'/%3E%3Crect x='9' y='7' width='1' height='1' fill='%23a8a5a0'/%3E%3Crect x='11' y='7' width='1' height='1' fill='%23a8a5a0'/%3E%3C/svg%3E">
        <title inertia>{{ config('app.name', 'Gamefy') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
