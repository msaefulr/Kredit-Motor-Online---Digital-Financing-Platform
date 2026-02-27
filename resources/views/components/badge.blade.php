@props(['type' => 'default'])

@php
    $classes = [
        'default' => 'bg-gray-100 text-gray-700',
        'success' => 'bg-emerald-50 text-emerald-700 border border-emerald-100',
        'warning' => 'bg-amber-50 text-amber-700 border border-amber-100',
        'danger' => 'bg-rose-50 text-rose-700 border border-rose-100',
        'info' => 'bg-blue-50 text-blue-700 border border-blue-100',
    ];
    $class = $classes[$type] ?? $classes['default'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold $class"]) }}>
    {{ $slot }}
</span>