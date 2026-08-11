@props(['status'])

@php
    $labels = [
        'pending' => 'En attente',
        'processing' => 'En cours',
        'completed' => 'Terminée',
        'failed' => 'Échec',
    ];

    $colors = [
        'pending' => 'bg-amber-100 text-amber-700',
        'processing' => 'bg-amber-100 text-amber-700',
        'completed' => 'bg-emerald-100 text-emerald-700',
        'failed' => 'bg-red-100 text-red-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $colors[$status] ?? 'bg-gray-100 text-gray-600' }}">
    @if (in_array($status, ['pending', 'processing']))
        <svg class="mr-1.5 h-3 w-3 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
        </svg>
    @endif
    {{ $labels[$status] ?? $status }}
</span>