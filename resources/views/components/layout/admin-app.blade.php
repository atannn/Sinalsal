<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sinalsal Admin' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    },
                    colors: {
                        solar: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e'
                        },
                        energy: {
                            100: '#fef3c7',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706'
                        }
                    }
                }
            }
        }
    </script>
    @stack('head')
    <style>
        body {
            font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50">
    <div class="flex h-screen overflow-hidden">
        @include('admin.partials.sidebar')

        <div class="flex-1 flex flex-col overflow-hidden relative">
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6 z-40 sticky top-0">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-slate-800 capitalize">{{ $pageTitle ?? 'Dashboard' }}</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div
                        class="hidden md:flex items-center text-sm text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full">
                        <i data-lucide="calendar" class="w-4 h-4 mr-2"></i>
                        <span>{{ now()->locale(app()->getLocale())->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-3 pl-4 border-l border-slate-200">
                        <div class="text-right hidden md:block">
                            <div class="text-sm font-bold text-slate-800">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="text-xs text-solar-600">{{ auth()->user()->role ?? 'Admin' }}</div>
                        </div>
                        <a href="{{ route('admin.profile') }}"
                            class="w-9 h-9 bg-gradient-to-br from-solar-500 to-solar-700 rounded-lg flex items-center justify-center text-white font-bold shadow-lg ring-2 ring-white hover:ring-solar-200 focus:outline-none focus:ring-2 focus:ring-solar-300">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </a>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        if (window.lucide) window.lucide.createIcons();
    </script>
    @stack('scripts')
</body>

</html>
