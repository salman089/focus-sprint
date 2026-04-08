<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Focus Sprint</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,700,900&display=swap" rel="stylesheet" />
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='50' fill='%236366f1'/></svg>">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="flex flex-col items-center justify-center min-h-screen p-6 font-sans antialiased text-white bg-black bg-center bg-no-repeat bg-cover lg:p-8"
    style="background-image: url('{{ asset('background-img.jpg') }}'); background-attachment: fixed;">

    <header class="w-full max-w-4xl mb-auto text-sm lg:mb-12">
        @if (Route::has('login'))
            <nav class="flex items-center justify-end gap-4 py-4">
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="inline-block px-6 py-2.5 font-bold text-white transition-all border rounded-full bg-white/10 border-white/20 hover:bg-white/20 backdrop-blur-md shadow-[0_0_15px_rgba(255,255,255,0.1)] hover:scale-105">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-block px-5 py-2 font-bold text-gray-300 transition-all rounded-full hover:text-white hover:bg-white/10">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="inline-block px-6 py-2.5 font-bold text-white transition-all border rounded-full bg-white/10 border-white/20 hover:bg-white/20 backdrop-blur-md shadow-[0_0_15px_rgba(255,255,255,0.1)] hover:scale-105">
                            Start for Free
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main
        class="flex flex-col items-center justify-center w-full max-w-3xl p-10 mt-10 mb-auto text-center border shadow-2xl lg:p-16 bg-black/40 backdrop-blur-xl border-white/10 rounded-3xl animate-fade-in-up">

        <div
            class="flex items-center justify-center w-20 h-20 mx-auto mb-8 border rounded-full shadow-inner bg-indigo-900/30 border-indigo-500/30">
            <svg class="w-10 h-10 text-indigo-400 drop-shadow-md" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>

        <h1
            class="mb-6 text-5xl font-black tracking-tight text-transparent drop-shadow-lg bg-clip-text bg-gradient-to-b from-white to-gray-400 lg:text-6xl">
            Focus Sprint
        </h1>

        <p class="mb-10 text-lg font-medium text-gray-300 lg:text-xl lg:px-10">
            Defeat decision paralysis. A strict, distraction-free environment that forces you to tackle your to-do list
            one task at a time.
        </p>

        @auth
            <a href="{{ url('/dashboard') }}"
                class="px-10 py-4 font-bold text-white transition-all duration-300 border shadow-2xl bg-indigo-600/80 border-indigo-400/50 rounded-xl hover:bg-indigo-500 hover:scale-105 hover:shadow-[0_0_30px_rgba(99,102,241,0.5)]">
                Resume Your Sprint
            </a>
        @else
            <a href="{{ route('register') }}"
                class="px-10 py-4 font-bold text-white transition-all duration-300 border shadow-2xl bg-indigo-600/80 border-indigo-400/50 rounded-xl hover:bg-indigo-500 hover:scale-105 hover:shadow-[0_0_30px_rgba(99,102,241,0.5)]">
                Create Your Queue
            </a>
        @endauth
    </main>

    <footer class="w-full max-w-4xl py-6 mt-12 text-sm font-medium text-center text-gray-500">
        Built with Laravel v{{ app()->version() }} & Livewire
    </footer>

</body>

</html>
