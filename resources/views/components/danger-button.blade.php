<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-rose-600 border border-transparent rounded-none font-bold text-xs text-white uppercase tracking-wider hover:bg-rose-700 active:scale-95 focus:outline-none focus:ring-1 focus:ring-rose-500 transition-all duration-150 cursor-pointer shadow-sm']) }}>
    {{ $slot }}
</button>
