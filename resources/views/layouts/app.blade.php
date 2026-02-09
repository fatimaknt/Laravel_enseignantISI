<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gestion Enseignants') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .fade-in {
            animation: fadeIn .35s ease both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 min-h-screen">
    <header class="app-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-3">
                    <span class="brand-icon">
                        <span class="material-symbols-outlined">menu_book</span>
                    </span>
                    <span class="text-lg font-semibold tracking-tight">Cours</span>
                </a>
                <nav class="flex items-center gap-2">
                    <a href="{{ route('enseignants.index') }}" class="nav-link">
                        <span class="material-symbols-outlined">people</span>
                        <span>Enseignants</span>
                    </a>
                </nav>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded fade-in">
                {{ session('success') }}
            </div>
        @endif

        <main class="page-panel fade-in">@yield('content')</main>
    </div>

    <footer class="py-6 text-center text-sm text-gray-500">
        <div class="max-w-7xl mx-auto px-4">
            <span>&copy; {{ date('Y') }} {{ config('app.name', 'Gestion Enseignants') }}. Tous droits
                réservés.</span>
        </div>
    </footer>
    @stack('scripts')
</body>

</html>
