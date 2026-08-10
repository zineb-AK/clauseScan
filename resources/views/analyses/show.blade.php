@extends('layouts.app')

@section('title', 'Analyse #'.$analysis->id.' — ClauseScan')

@if (in_array($analysis->status, ['pending', 'processing']))
    @section('head')
        <meta http-equiv="refresh" content="10">
    @endsection
@endif

@section('content')
    <div>
        <a href="{{ route('contracts.show', $analysis->contract_id) }}" class="text-sm font-medium text-primary hover:underline">
            ← {{ $analysis->contract?->title }}
        </a>

        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-primary">Analyse #{{ $analysis->id }}</h1>
                <p class="mt-1 text-sm text-gray-500">
                    {{ $analysis->created_at->translatedFormat('d F Y à H:i') }}
                    · <x-status-badge :status="$analysis->status" />
                </p>
            </div>

            @if ($analysis->status === 'done')
                <a href="{{ route('analyses.report', $analysis) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Télécharger le rapport PDF
                </a>
            @endif
        </div>

        @if (in_array($analysis->status, ['pending', 'processing']))
            <div class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 px-6 py-12 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center">
                    <svg class="h-8 w-8 animate-spin text-amber-600" viewBox="0 0 24 24" fill="none">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                </div>
                <h2 class="mt-4 text-lg font-semibold text-amber-800">
                    Analyse en cours...
                </h2>
                <p class="mt-2 text-sm text-amber-700">
                    L'intelligence artificielle analyse votre contrat. La page se rafraîchit automatiquement.
                </p>
            </div>
        @elseif ($analysis->status === 'failed')
            <div class="mt-8 rounded-2xl border border-red-200 bg-red-50 px-6 py-10 text-center">
                <h2 class="text-lg font-semibold text-red-800">L'analyse a échoué</h2>
                <p class="mt-2 text-sm text-red-700">
                    Un problème est survenu pendant l'analyse de ce contrat. Vous pouvez relancer une analyse.
                </p>
                <form method="POST" action="{{ route('contracts.analyze', $analysis->contract_id) }}" class="mt-6">
                    @csrf
                    <button type="submit"
                            class="rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                        Relancer l'analyse
                    </button>
                </form>
            </div>
        @else
            <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-primary">Informations extraites</h2>
                    <dl class="mt-4 space-y-4">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Durée du contrat</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $analysis->results->duree }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Préavis</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $analysis->results->preavis }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Pénalités</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $analysis->results->penalites }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Conditions de résiliation</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $analysis->results->conditions_resiliation }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6">
                    <h2 class="text-lg font-semibold text-primary">Clauses identifiées</h2>

                    @if ($analysis->clauses->isEmpty())
                        <p class="mt-4 text-sm text-gray-500">Aucune clause n'a été identifiée dans ce contrat.</p>
                    @else
                        <ul class="mt-4 space-y-4">
                            @foreach ($analysis->clauses as $clause)
                                <li class="rounded-xl border border-gray-100 bg-gray-50 p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-sm font-semibold text-gray-900">{{ $clause->type }}</span>
                                        <x-risk-badge :level="$clause->risk_level" />
                                    </div>
                                    <p class="mt-2 text-xs text-gray-600">{{ $clause->content }}</p>
                                    <p class="mt-2 rounded-lg bg-white p-3 text-sm text-gray-700">{{ $clause->explanation }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endsection