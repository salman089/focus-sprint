<div x-data="{ mobileMenuOpen: false }" class="relative z-50 w-full max-w-6xl px-4 pt-6 mx-auto sm:px-6 lg:px-8">

    <nav
        class="px-6 py-3 transition-all duration-300 border rounded-full shadow-2xl bg-black/40 backdrop-blur-2xl border-white/10">
        <div class="flex items-center justify-between h-10">

            <div class="flex items-center gap-6">
                <a href="/"class="flex items-center gap-3 group">
                    <span class="relative flex w-3 h-3">
                        <span
                            class="absolute inline-flex w-full h-full bg-indigo-400 rounded-full opacity-75 animate-ping"></span>
                        <span class="relative inline-flex w-3 h-3 bg-indigo-500 rounded-full"></span>
                    </span>
                    <span
                        class="text-lg font-black tracking-widest text-transparent uppercase transition-all bg-clip-text bg-gradient-to-r from-white to-gray-400 group-hover:to-white">
                        Focus Sprint
                    </span>
                </a>

                <div class="items-center hidden ml-4 space-x-6 md:flex">
                    <a href="{{ route('dashboard') }}"
                        class="text-sm font-bold transition-all px-4 py-2 rounded-full
                        {{ request()->routeIs('dashboard')
                            ? 'text-white bg-white/10 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)]'
                            : 'text-gray-400 hover:text-white hover:bg-white/5' }}">
                        Start Sprint
                    </a>
                </div>
            </div>

            <div class="hidden md:flex sm:items-center">
                <div x-data="{ dropdownOpen: false }" class="relative">

                    <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false"
                        class="flex items-center gap-2 px-4 py-2 text-sm font-bold text-gray-300 transition-all border border-transparent rounded-full hover:bg-white/10 hover:text-white focus:outline-none">
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': dropdownOpen }"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div x-show="dropdownOpen" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-[-10px]"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-[-10px]"
                        class="absolute right-0 w-48 mt-3 overflow-hidden origin-top-right border shadow-2xl bg-black/80 backdrop-blur-3xl border-white/10 rounded-2xl"
                        style="display: none;">

                        <div class="py-1">
                            <a href="{{ route('profile.edit') }}"
                                class="block px-4 py-3 text-sm font-medium text-gray-300 transition-colors hover:bg-white/10 hover:text-white">
                                Account Profile
                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full px-4 py-3 text-sm font-medium text-left text-red-400 transition-colors hover:bg-red-500/10 hover:text-red-300">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                    class="inline-flex items-center justify-center p-2 text-gray-400 transition-colors rounded-full hover:text-white hover:bg-white/10 focus:outline-none">
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': mobileMenuOpen, 'inline-flex': !mobileMenuOpen }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !mobileMenuOpen, 'inline-flex': mobileMenuOpen }" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    <div x-show="mobileMenuOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-4" class="absolute left-0 right-0 px-4 mt-4 md:hidden"
        style="display: none;">

        <div class="p-4 border shadow-2xl bg-black/80 backdrop-blur-3xl border-white/10 rounded-3xl">
            <div class="pb-3 space-y-1 border-b border-white/10">
                <a href="{{ route('dashboard') }}"
                    class="block px-4 py-3 text-base font-bold transition-all rounded-xl
                    {{ request()->routeIs('dashboard')
                        ? 'text-white bg-white/10 shadow-[inset_0_1px_1px_rgba(255,255,255,0.15)]'
                        : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    Start Sprint
                </a>
            </div>

            <div class="pt-4">
                <div class="px-4 mb-4">
                    <div class="text-base font-bold text-white">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-400">{{ Auth::user()->email }}</div>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-3 text-sm font-medium text-gray-300 transition-colors rounded-xl hover:bg-white/10 hover:text-white">
                        Account Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-3 text-sm font-medium text-left text-red-400 transition-colors rounded-xl hover:bg-red-500/10 hover:text-red-300">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
