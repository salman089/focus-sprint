<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-8 py-3.5 text-sm sm:text-base font-bold text-white transition-all duration-200 border shadow-lg bg-indigo-600/80 border-indigo-500/50 backdrop-blur-md rounded-xl hover:bg-indigo-500 hover:shadow-[0_0_30px_rgba(99,102,241,0.4)] hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-black']) }}>
    {{ $slot }}
</button>
