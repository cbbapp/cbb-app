<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-primary inline-flex items-center gap-2']) }}>
    {{ $slot }}
</button>
