@extends('layouts.app')

@section('title', $contract->title.' — ClauseScan')

@section('content')
    <div>
        <a href="{{ route('contracts.index') }}" class="text-sm font-medium text-primary hover:underline">
            ← Retour à mes contrats
        </a>

        <div class="mt-4 rounded-2xl border border-gray-200 bg-white">
            <div class="flex flex-col gap-6 p-6 sm:flex-row sm:items-start sm:justify-between sm:p-8">
                <div class="min-w-0">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <div>
                            <h1 class="text-xl font-bold text-primary sm:text-2xl">{{ $contract->title }}</h1>
                            <p class="mt-0.5 text-sm text-gray-500">
                                Importé le {{ $contract->created_at->translatedFormat('d F Y à H:i') }}
                            </p>
                        </div>
                    </div>

                    <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-xl bg-gray-50 p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Source</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $contract->source_type === 'pdf' ? 'Fichier PDF' : 'Texte libre' }}
                            </dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Analyses</dt>
                            <dd class="mt-1 text-sm font-semibold text-gray-900">{{ $analyses->count() }}</dd>
                        </div>
                        <div class="rounded-xl bg-gray-50 p-4">
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500">Dernière analyse</dt>
                            <dd class="mt-1">
                                @if ($analyses->isEmpty())
                                    <span class="text-sm font-semibold text-gray-400">Aucune</span>
                                @else
                                    <x-status-badge :status="$analyses->first()->status" />
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="flex shrink-0 flex-wrap items-center gap-2">
                    @php
                        $inProgress = $analyses->contains(fn ($analysis) => in_array($analysis->status, ['pending', 'processing']));
                        $latestDone = $analyses->first(fn ($analysis) => $analysis->status === 'completed');
                    @endphp

                    <form method="POST" action="{{ route('contracts.analyze', $contract) }}">
                        @csrf
                        <button type="submit" {{ $inProgress ? 'disabled' : '' }}
                                class="inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800 disabled:cursor-not-allowed disabled:opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                            Lancer une analyse
                        </button>
                    </form>

                    @if ($latestDone)
                        <a href="{{ route('analyses.report', $latestDone) }}"
                           class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Rapport PDF
                        </a>
                    @endif

                    <form method="POST" action="{{ route('contracts.destroy', $contract) }}"
                          onsubmit="return confirm('Confirmer la suppression de ce contrat et de toutes ses analyses ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-lg border border-red-200 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <h2 class="mt-10 text-lg font-semibold text-primary">Historique des analyses</h2>

        @if ($analyses->isEmpty())
            <div class="mt-4 rounded-2xl border-2 border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                <p class="text-gray-500">
                    Ce contrat n'a pas encore été analysé.
                    Lancez une analyse pour comprendre ses clauses importantes et ses risques.
                </p>
            </div>
        @else
            <div class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-white">
                <ul class="divide-y divide-gray-100">
                    @foreach ($analyses as $analysis)
                        <li class="flex items-center justify-between gap-4 px-6 py-4">
                            <a href="{{ route('analyses.show', $analysis) }}"
                               class="min-w-0 font-medium text-gray-900 hover:text-primary">
                                Analyse #{{ $analysis->id }}
                                <span class="ml-2 text-xs font-normal text-gray-500">
                                    {{ $analysis->created_at->translatedFormat('d F Y à H:i') }}
                                </span>
                            </a>
                            <x-status-badge :status="$analysis->status" />
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection