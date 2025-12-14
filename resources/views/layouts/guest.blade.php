<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center relative overflow-hidden">

    <!-- ✨ Bintang bergerak -->
    <div class="bg-stars"></div>

    <!-- Konten halaman (login) -->
    <div class="z-10 flex items-center justify-center w-full px-6">
        {{ $slot }}
    </div>

</body>
</html>
