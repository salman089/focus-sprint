@props(['value'])

<label {{ $attributes->merge(['class' => 'block mb-2 text-sm font-bold tracking-wide text-gray-300']) }}>
    {{ $value ?? $slot }}
</label>
