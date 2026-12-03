<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-md border border-barroc-black bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-barroc-black shadow-sm transition duration-150 ease-in-out hover:border-barroc-gold hover:bg-yellow-50 focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
