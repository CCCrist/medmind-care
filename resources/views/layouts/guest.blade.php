<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'MedMind Care') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-gradient-to-br from-slate-50 via-blue-50/40 to-teal-50/40">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
            <div class="w-full sm:max-w-md bg-white border border-slate-200 shadow-sm rounded-2xl px-6 py-8 sm:px-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-[11px] text-slate-400 text-center">
                &copy; {{ date('Y') }} MedMind Care &bull; Ekosistem Triase Klinis, Telekonsultasi & E-Pharmacy Terpadu
            </p>
        </div>
    </body>
</html>