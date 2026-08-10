<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'ClauseScan') }} — Comprendre vos contrats grâce à l'IA</title>

        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="min-h-screen bg-white font-sans text-gray-800 antialiased">

        <nav class="border-b border-gray-100 bg-white/80 backdrop-blur">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="text-lg font-bold text-primary">ClauseScan</span>
                </a>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                        Créer un compte
                    </a>
                </div>
            </div>
        </nav>

        <header class="relative overflow-hidden bg-gray-50">
            <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-28 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <h1 class="text-4xl font-bold tracking-tight text-primary sm:text-5xl">
                        Comprenez vos contrats avant de signer
                    </h1>
                    <p class="mt-6 text-lg text-gray-600">
                        ClauseScan analyse vos baux de location et contrats de prestation grâce à l'intelligence artificielle,
                        détecte les clauses à risque et les explique en langage simple.
                    </p>
                    <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="{{ route('register') }}"
                           class="w-full rounded-xl bg-primary px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-blue-800 sm:w-auto">
                            Commencer gratuitement
                        </a>
                        <a href="{{ route('login') }}"
                           class="w-full rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 sm:w-auto">
                            J'ai déjà un compte
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-2xl font-bold text-primary">Ce que ClauseScan fait pour vous</h2>
            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Importez votre contrat</h3>
                    <p class="mt-2 text-sm text-gray-500">Envoyez un PDF ou collez simplement le texte de votre contrat.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Analyse par IA</h3>
                    <p class="mt-2 text-sm text-gray-500">L'IA extrait la durée, le préavis, les pénalités et les conditions de résiliation.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Détectez les risques</h3>
                    <p class="mt-2 text-sm text-gray-500">Chaque clause est évaluée : risque faible, moyen ou élevé.</p>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Expliquez en clair</h3>
                    <p class="mt-2 text-sm text-gray-500">Recevez des explications simples, compréhensibles sans connaissances juridiques.</p>
                </div>
            </div>
        </section>

        <section class="bg-primary">
            <div class="mx-auto max-w-4xl px-4 py-16 text-center sm:px-6">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Prêt à mieux comprendre vos contrats ?</h2>
                <p class="mt-4 text-blue-100">
                    Créez votre compte gratuitement et importez votre premier contrat en quelques secondes.
                </p>
                <a href="{{ route('register') }}"
                   class="mt-8 inline-block rounded-xl bg-white px-6 py-3 text-sm font-semibold text-primary hover:bg-blue-50">
                    Créer mon compte
                </a>
            </div>
        </section>

        <footer class="border-t border-gray-100 bg-white py-8">
            <div class="mx-auto max-w-7xl px-4 text-center text-sm text-gray-500">
                ClauseScan — Comprendre vos contrats grâce à l'IA
            </div>
        </footer>

    </body>
</html>