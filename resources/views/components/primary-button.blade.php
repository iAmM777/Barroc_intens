<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-md border border-barroc-black bg-barroc-black px-4 py-2 text-xs font-semibold uppercase tracking-widest text-barroc-gold transition duration-150 ease-in-out hover:border-barroc-gold hover:bg-barroc-gold hover:text-barroc-black focus:outline-none focus:ring-2 focus:ring-barroc-gold focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
