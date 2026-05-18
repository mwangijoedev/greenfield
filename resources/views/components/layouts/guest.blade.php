<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Greenfield Institute') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-50 flex items-center justify-center font-sans antialiased">

    <div class="w-full max-w-md px-6 py-10">

        {{-- Logo / Brand --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">
                Greenfield <span class="text-green-600">Institute</span>
            </h1>
            <p class="text-sm text-gray-500 mt-1">Course Registration System</p>
        </div>

        {{-- Page Content --}}
        {{ $slot }}

    </div>

    @livewireScripts
</body>
</html>