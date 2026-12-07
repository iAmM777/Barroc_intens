@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-barroc-gold bg-white/10 py-2 ps-3 pe-4 text-start text-base font-medium text-barroc-gold transition duration-150 ease-in-out focus:border-barroc-gold focus:text-barroc-gold focus:outline-none'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-gray-300 transition duration-150 ease-in-out hover:border-white/30 hover:bg-white/5 hover:text-white focus:border-barroc-gold focus:text-barroc-gold focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
