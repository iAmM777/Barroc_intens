<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-barroc-yellow border border-transparent rounded-md font-semibold text-xs text-barroc-dark uppercase tracking-widest hover:bg-barroc-yellow-dark focus:bg-barroc-yellow-dark active:bg-barroc-yellow-dark focus:outline-none focus:ring-2 focus:ring-barroc-dark focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
