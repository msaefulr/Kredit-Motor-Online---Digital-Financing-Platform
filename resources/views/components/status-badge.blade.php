@props(['status'])

@php
    $classes = '';
    $label = $status;

    switch (strtolower($status)) {
        // Pengajuan Status
        case 'menunggu':
            $classes = 'bg-yellow-100 text-yellow-800 border-yellow-200';
            break;
        case 'diproses':
            $classes = 'bg-blue-100 text-blue-800 border-blue-200';
            break;
        case 'bermasalah':
            $classes = 'bg-orange-100 text-orange-800 border-orange-200';
            break;
        case 'dibatalkan':
        case 'dibatalkan penjual':
            $classes = 'bg-red-100 text-red-800 border-red-200';
            break;
        case 'diterima':
        case 'disetujui':
        case 'lunas':
        case 'sukses':
            $classes = 'bg-green-100 text-green-800 border-green-200';
            break;

        // Kredit Status
        case 'dicicil':
            $classes = 'bg-indigo-100 text-indigo-800 border-indigo-200';
            break;
        case 'macet':
            $classes = 'bg-purple-100 text-purple-800 border-purple-200';
            break;

        // Generic defaults
        case 'menunggu konfirmasi':
            $classes = 'bg-yellow-100 text-yellow-800 border-yellow-200';
            break;
        case 'ditolak':
            $classes = 'bg-red-100 text-red-800 border-red-200';
            break;

        default:
            $classes = 'bg-gray-100 text-gray-800 border-gray-200';
            break;
    }
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border ' . $classes]) }}>
    {{ ucwords($label) }}
</span>