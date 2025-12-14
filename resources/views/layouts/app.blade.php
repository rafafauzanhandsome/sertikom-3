<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-900 text-white">
    <div class="min-h-screen flex">

        <!-- SIDEBAR -->
        <aside class="w-60 bg-gray-800 border-r border-gray-700">
            @include('layouts.sidebar')
        </aside>

        <!-- MAIN CONTENT -->
        <div class="flex-1 p-6">

            @isset($header)
                <div class="text-2xl font-bold mb-4">
                    {{ $header }}
                </div>
            @endisset

            {{ $slot }}
        </div>
    </div>
</body>
</html>
