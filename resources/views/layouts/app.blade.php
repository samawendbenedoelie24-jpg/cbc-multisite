<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CBC Multisite</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cbc-soft text-gray-800">

<div class="min-h-screen">

    {{-- Navbar --}}
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <h1 class="text-xl font-bold text-cbc-primary">CBC Multisite</h1>
            <input type="text" placeholder="Rechercher..."
                class="bg-gray-100 rounded-full px-4 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-cbc-primary">
        </div>
    </header>

    {{-- Main --}}
    <main class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-12 gap-6">

        {{-- Sidebar gauche --}}
        <aside class="col-span-3 hidden lg:block">
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition-all duration-200">
                <p class="font-semibold mb-2">Navigation</p>
                <ul class="space-y-2 text-sm">
                    <li class="hover:text-cbc-primary cursor-pointer"><a href="{{ route('home') }}">🏠 Accueil</a></li>
                    <li class="hover:text-cbc-primary cursor-pointer"><a href="{{ route('siege') }}">🏢 Siège</a></li>
                    <li class="hover:text-cbc-primary cursor-pointer"><a href="{{ route('annexe') }}">📍 Annexe</a></li>
                </ul>
            </div>
        </aside>

        {{-- Feed --}}
        <section class="col-span-12 lg:col-span-6 space-y-6">
            @yield('content')
        </section>

        {{-- Sidebar droite --}}
        <aside class="col-span-3 hidden lg:block">
            <div class="bg-white rounded-xl shadow p-4 hover:shadow-lg transition-all duration-200">
                <p class="font-semibold mb-2">Infos CBC</p>
                <p class="text-sm text-gray-600">Plateforme centralisée pour gérer les sites CBC.</p>
            </div>
        </aside>

    </main>
</div>
</body>
</html>
