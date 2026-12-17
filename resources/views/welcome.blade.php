<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 font-sans text-gray-900 antialiased">

    <header class="bg-white shadow-sm">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <span class="text-lg font-bold text-indigo-600">Perpustakaan</span>

            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('lang.switch', 'id') }}"
                   class="{{ app()->getLocale() === 'id' ? 'font-bold text-indigo-600' : 'text-gray-500' }}">ID</a>
                <span class="text-gray-300">|</span>
                <a href="{{ route('lang.switch', 'en') }}"
                   class="{{ app()->getLocale() === 'en' ? 'font-bold text-indigo-600' : 'text-gray-500' }}">EN</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">{{ __('ui.dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-indigo-600">{{ __('ui.login') }}</a>
                    <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-white">{{ __('ui.register') }}</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-10 px-4 py-12">
        <section class="rounded-2xl bg-white p-8 text-center shadow sm:p-12">
            <h1 class="text-3xl font-bold sm:text-4xl">{{ __('ui.landing_title') }}</h1>
            <p class="mx-auto mt-4 max-w-xl text-gray-600">{{ __('ui.landing_desc') }}</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-white">{{ __('ui.dashboard') }}</a>
                @else
                    <a href="{{ route('register') }}" class="rounded-md bg-indigo-600 px-6 py-3 text-white">{{ __('ui.register') }}</a>
                    <a href="{{ route('login') }}" class="rounded-md border border-gray-300 px-6 py-3 text-gray-700">{{ __('ui.login') }}</a>
                @endauth
            </div>
        </section>

        <section class="grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-indigo-600">{{ __('ui.feature_catalog_title') }}</h3>
                <p class="mt-2 text-sm text-gray-600">{{ __('ui.feature_catalog_desc') }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-indigo-600">{{ __('ui.feature_loan_title') }}</h3>
                <p class="mt-2 text-sm text-gray-600">{{ __('ui.feature_loan_desc') }}</p>
            </div>
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-indigo-600">{{ __('ui.feature_history_title') }}</h3>
                <p class="mt-2 text-sm text-gray-600">{{ __('ui.feature_history_desc') }}</p>
            </div>
        </section>
    </main>

    <footer class="py-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </footer>
</body>
</html>
