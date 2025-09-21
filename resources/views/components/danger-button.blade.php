<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center gap-2 rounded-full bg-rose-600 px-5 py-2 text-sm font-semibold text-white shadow-lg shadow-rose-600/40 transition hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-400']) }}>
    {{ $slot }}
</button>
