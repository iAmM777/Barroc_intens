@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-barroc-gold px-1 pt-1 text-sm font-medium leading-5 text-barroc-gold transition duration-150 ease-in-out focus:border-barroc-gold focus:outline-none'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-gray-300 transition duration-150 ease-in-out hover:border-white/30 hover:text-white focus:border-barroc-gold focus:text-barroc-gold focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
