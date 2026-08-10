@extends('layouts.app')

@section('title', 'Importer un contrat — ClauseScan')

@section('content')
    <div>
        <a href="{{ route('contracts.index') }}" class="text-sm font-medium text-primary hover:underline">
            ← Retour à mes contrats
        </a>
        <h1 class="mt-4 text-2xl font-bold text-primary">Importer un contrat</h1>
        <p class="mt-1 text-sm text-gray-500">
            Choisissez un fichier PDF ou collez directement le texte de votre contrat.
        </p>
    </div>

    <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 sm:p-8">
        <form method="POST" action="{{ route('contracts.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <div>
                <span class="text-sm font-medium text-gray-700">Mode d'import</span>

                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                        <input type="radio" name="mode" value="pdf" checked
                               class="mt-0.5 text-blue-600 focus:ring-blue-500"
                               onchange="document.getElementById('pdf-field').classList.remove('hidden'); document.getElementById('text-field').classList.add('hidden');">
                        <span>
                            <span class="block text-sm font-semibold text-gray-900">Fichier PDF</span>
                            <span class="mt-1 block text-xs text-gray-500">Un fichier PDF contenant du texte sélectionnable, 10 Mo maximum.</span>
                        </span>
                    </label>

                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition-colors has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50">
                        <input type="radio" name="mode" value="text"
                               class="mt-0.5 text-blue-600 focus:ring-blue-500"
                               onchange="document.getElementById('text-field').classList.remove('hidden'); document.getElementById('pdf-field').classList.add('hidden');">
                        <span>
                            <span class="block text-sm font-semibold text-gray-900">Texte libre</span>
                            <span class="mt-1 block text-xs text-gray-500">Collez le contenu de votre contrat directement.</span>
                        </span>
                    </label>
                </div>
            </div>

            <div id="pdf-field">
                <label for="contract" class="block text-sm font-medium text-gray-700">Fichier PDF</label>
                <div class="mt-2 rounded-xl border-2 border-dashed border-gray-300 bg-gray-50 p-8 text-center">
                    <input id="contract" type="file" name="contract" accept="application/pdf"
                           class="mx-auto block w-full max-w-sm text-sm text-gray-600 file:mr-3 file:rounded-lg file:border-0 file:bg-primary file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-blue-800">
                    <p class="mt-3 text-xs text-gray-400">Formats acceptés : PDF uniquement — 10 Mo maximum.</p>
                </div>
            </div>

            <div id="text-field" class="hidden">
                <label for="content" class="block text-sm font-medium text-gray-700">Contenu du contrat</label>
                <textarea id="content" name="content" rows="12"
                          class="mt-2 block w-full rounded-xl border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('content') }}</textarea>
                <p class="mt-1 text-xs text-gray-400">100 000 caractères maximum.</p>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('contracts.index') }}"
                   class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit"
                        class="rounded-lg bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Importer le contrat
                </button>
            </div>
        </form>
    </div>
@endsection