@extends('layouts.app')

@section('title', 'Tableau de bord — ClauseScan')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-primary">Bonjour, {{ auth()->user()->name }}</h1>
            <p class="mt-1 text-sm text-gray-500">
                Voici un aperçu de vos contrats et analyses.
            </p>
        </div>
        <a href="{{ route('contracts.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Importer un contrat
        </a>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Contrats importés</p>
            <p class="mt-2 text-3xl font-bold text-primary">{{ $stats['contracts'] }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Analyses en cours</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ $stats['analyses_pending'] }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Analyses terminées</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">{{ $stats['analyses_done'] }}</p>
        </div>
        <div class="rounded-2xl border border-gray-200 bg-white p-5">
            <p class="text-sm text-gray-500">Clauses à risque élevé</p>
            <p class="mt-2 text-3xl font-bold text-red-600">{{ $stats['risks_high'] }}</p>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-gray-200 bg-white">
        <div class="border-b border-gray-200 px-6 py-4">
            <h2 class="text-lg font-semibold text-primary">Analyses récentes</h2>
        </div>

        @if ($recentAnalyses->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-gray-500">Aucune analyse pour le moment.</p>
                <a href="{{ route('contracts.create') }}" class="mt-4 inline-block text-sm font-semibold text-primary hover:underline">
                    Importer votre premier contrat →
                </a>
            </div>
        @else
            <ul class="divide-y divide-gray-100">
                @foreach ($recentAnalyses as $analysis)
                    <li class="flex items-center justify-between gap-4 px-6 py-4">
                        <div class="min-w-0">
                            <a href="{{ route('analyses.show', $analysis) }}"
                               class="font-medium text-gray-900 hover:text-primary">
                                {{ $analysis->contract?->title ?? 'Contrat' }}
                            </a>
                            <p class="mt-0.5 text-xs text-gray-500">
                                {{ $analysis->created_at->translatedFormat('d F Y à H:i') }}
                            </p>
                        </div>
                        <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-1 text-xs font-semibold
                            {{ $analysis->status === 'completed' ? 'bg-emerald-100 text-emerald-700' : ($analysis->status === 'failed' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                            {{ $analysis->status === 'completed' ? 'Terminée' : ($analysis->status === 'failed' ? 'Échec' : ($analysis->status === 'processing' ? 'En cours' : 'En attente')) }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection