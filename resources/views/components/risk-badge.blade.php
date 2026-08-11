@props(['level'])

@php
    $labels = [
        'faible' => 'Risque faible',
        'moyen' => 'Risque moyen',
        'élevé' => 'Risque élevé',
    ];

    $colors = [
        'faible' => 'bg-emerald-100 text-emerald-700',
        'moyen' => 'bg-amber-100 text-amber-700',
        'élevé' => 'bg-red-100 text-red-700',
    ];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $colors[$level] ?? 'bg-gray-100 text-gray-600' }}">
    {{ $labels[$level] ?? $level }}
</span>
