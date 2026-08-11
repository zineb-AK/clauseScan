@extends('layouts.app')

@section('title', 'Mes contrats — ClauseScan')

@section('content')
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-primary">Mes contrats</h1>
            <p class="mt-1 text-sm text-gray-500">
                Tous vos contrats importés et leurs analyses.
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

    @if ($contracts->isEmpty())
        <div class="mt-8 rounded-2xl border-2 border-dashed border-gray-300 bg-white px-6 py-16 text-center">
            <p class="text-lg font-semibold text-gray-700">Aucun contrat importé</p>
            <p class="mt-2 text-sm text-gray-500">
                Importez un bail de location ou un contrat de prestation pour lancer une analyse IA.
            </p>
            <a href="{{ route('contracts.create') }}"
               class="mt-6 inline-block rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                Importer mon premier contrat
            </a>
        </div>
    @else
        <div class="mt-8 overflow-hidden rounded-2xl border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Titre</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Source</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Importé le</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @foreach ($contracts as $contract)
                            <tr class="hover:bg-gray-50">
                                <td class="max-w-xs truncate px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $contract->title }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $contract->source_type === 'pdf' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                                        {{ $contract->source_type === 'pdf' ? 'PDF' : 'Texte' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($contract->analyses->contains(fn ($analysis) => in_array($analysis->status, ['pending', 'processing'])))
                                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">Analyse en cours</span>
                                    @elseif ($contract->analyses->contains(fn ($analysis) => $analysis->status === 'completed'))
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700">Analysé</span>
                                    @elseif ($contract->analyses->isNotEmpty())
                                        <span class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">Échec</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">Non analysé</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $contract->created_at->translatedFormat('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('contracts.show', $contract) }}"
                                           class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            Détails
                                        </a>
                                        <form method="POST" action="{{ route('contracts.destroy', $contract) }}"
                                              onsubmit="return confirm('Confirmer la suppression de ce contrat ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-sm font-medium text-red-600 hover:bg-red-50">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $contracts->links() }}
        </div>
    @endif
@endsection