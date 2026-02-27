@props(['variant' => 'primary'])

@php
    $variants = [
        'primary' => 'bg-black text-white hover:bg-gray-800 shadow-sm shadow-black/10',
        'secondary' => 'bg-white text-gray-900 border border-gray-200 hover:bg-gray-50',
        'outline' => 'bg-transparent text-black border border-black hover:bg-black hover:text-white',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700',
    ];
    $variantClass = $variants[$variant] ?? $variants['primary'];
@endphp

<button {{ $attributes->merge(['class' => "px-5 py-2.5 rounded-xl font-semibold transition-all duration-200 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed $variantClass"]) }}>
    {{ $slot }}
</button>