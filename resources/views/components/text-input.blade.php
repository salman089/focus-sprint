@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full p-4 text-base font-medium text-white placeholder-gray-500 transition-all border shadow-inner bg-black/50 border-white/20 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 focus:bg-black focus:shadow-[0_0_20px_rgba(99,102,241,0.2)]']) }}>
