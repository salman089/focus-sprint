<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Focus Sprint') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,700,900&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%236366f1'/></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-white bg-black bg-center bg-no-repeat bg-cover"
    style="background-image: url('{{ asset('background-img.jpg') }}'); background-attachment: fixed;">

    <div class="flex flex-col items-center min-h-screen px-4 pt-10 bg-black/20 sm:justify-center sm:pt-0 sm:px-0">

        <div class="mb-6 sm:mb-8">
            <a href="/" class="flex items-center gap-3 group">
                <span class="relative flex w-3 h-3 sm:w-4 sm:h-4">
                    <span
                        class="absolute inline-flex w-full h-full bg-indigo-400 rounded-full opacity-75 animate-ping"></span>
                    <span class="relative inline-flex w-full h-full bg-indigo-500 rounded-full"></span>
                </span>
                <span
                    class="text-2xl font-black tracking-widest text-transparent uppercase sm:text-3xl bg-clip-text bg-gradient-to-r from-white to-gray-400 drop-shadow-lg">
                    Focus Sprint
                </span>
            </a>
        </div>

        <div
            class="w-full px-6 py-8 overflow-hidden border shadow-2xl sm:mt-6 sm:px-10 sm:py-10 sm:max-w-md bg-black/40 backdrop-blur-2xl border-white/10 rounded-3xl sm:rounded-[2rem]">
            {{ $slot }}
        </div>

    </div>
</body>

</html>
