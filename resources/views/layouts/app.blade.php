<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Loyalty Churn Predictor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @if (session('success'))
            <div
                class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 shadow-sm"
                role="status"
            >
                <p>{{ session('success') }}</p>
                <button
                    type="button"
                    class="shrink-0 text-emerald-700 hover:text-emerald-900"
                    onclick="this.closest('[role=status]').remove()"
                    aria-label="Dismiss"
                >
                    &times;
                </button>
            </div>
        @endif

        @if (session('error'))
            <div
                class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900 shadow-sm"
                role="alert"
            >
                <p>{{ session('error') }}</p>
                <button
                    type="button"
                    class="shrink-0 text-red-700 hover:text-red-900"
                    onclick="this.closest('[role=alert]').remove()"
                    aria-label="Dismiss"
                >
                    &times;
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
