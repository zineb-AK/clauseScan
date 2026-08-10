@props(['level'])

@php
    $labels = [
        'low' => 'Risque faible',
        'medium' => 'Risque moyen',
        'high' => 'Risque élevé',
    ];

    $colors = [
        'low' => 'bg-emerald-100 text-emerald-700',
        'medium' => 'bg-amber-100 text-amber-700',
        'high' => 'bg-red-100 text-red-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $colors[$level] ?? 'bg-gray-100 text-gray-600' }}">
    {{ $labels[$level] ?? $level }}
</span>