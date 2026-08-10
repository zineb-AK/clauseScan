<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', config('app.name', 'ClauseScan'))</title>

        @yield('head')
        @fonts
        @vite('resources/css/app.css')
    </head>
    <body class="min-h-screen font-sans text-gray-800 bg-gray-50 antialiased">

        <nav class="bg-white border-b border-gray-200 sticky top-0 z-40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-8">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-primary text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </span>
                            <span class="text-lg font-bold text-primary">ClauseScan</span>
                        </a>

                        @auth
                            <div class="hidden sm:flex items-center gap-1">
                                <a href="{{ route('dashboard') }}"
                                   class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-100' }}">
                                    Tableau de bord
                                </a>
                                <a href="{{ route('contracts.index') }}"
                                   class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('contracts.*', 'analyses.*') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-100' }}">
                                    Mes contrats
                                </a>
                                <a href="{{ route('contracts.create') }}"
                                   class="rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('contracts.create') ? 'bg-primary/10 text-primary' : 'text-gray-600 hover:bg-gray-100' }}">
                                    Importer
                                </a>
                            </div>
                        @endauth
                    </div>

                    <div class="flex items-center gap-4">
                        @auth
                            <span class="hidden md:block text-sm text-gray-600">
                                {{ auth()->user()->name }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">
                                    Se déconnecter
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                               class="text-sm font-medium text-gray-600 hover:text-gray-900">
                                Connexion
                            </a>
                            <a href="{{ route('register') }}"
                               class="rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                                Créer un compte
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                    <p class="text-sm font-semibold text-red-800">Une erreur est survenue :</p>
                    <ul class="mt-1 list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-gray-200 bg-white py-6">
            <div class="mx-auto max-w-7xl px-4 text-center text-sm text-gray-500">
                ClauseScan — Comprendre vos contrats grâce à l'IA
            </div>
        </footer>

    </body>
</html>