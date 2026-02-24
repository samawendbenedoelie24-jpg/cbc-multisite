<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CBC Multi-site</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --cbc-blue: #003399;
            --cbc-gold: #FFCC00;
            --cbc-white: #FFFFFF;
        }
        body { font-family: 'Roboto', sans-serif; background-color: var(--cbc-white); }
        .btn-cbc { background-color: var(--cbc-blue); color: var(--cbc-white); border-radius: 8px; padding: 0.5rem 1.2rem; font-weight: 500; transition: 0.2s; }
        .btn-cbc:hover { background-color: #002366; }
        .btn-outline-cbc { border: 2px solid var(--cbc-blue); color: var(--cbc-blue); border-radius: 8px; padding: 0.5rem 1.2rem; font-weight: 500; transition: 0.2s; }
        .btn-outline-cbc:hover { background-color: var(--cbc-blue); color: var(--cbc-white); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

<header class="bg-var(--cbc-blue) text-white p-4 shadow-md">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">CBC Multi-site</h1>
        <nav>
            <a href="{{ route('welcome') }}" class="mr-4 hover:underline">Accueil</a>
            <a href="{{ route('login') }}" class="mr-4 hover:underline">Connexion</a>
            <a href="{{ route('register') }}" class="hover:underline">Inscription</a>
        </nav>
    </div>
</header>

<main class="flex-1 container mx-auto p-4">
    @yield('content')
</main>

<footer class="bg-gray-100 text-center p-4 text-sm">
    &copy; {{ date('Y') }} CBC Multi-site. Tous droits réservés.
</footer>

</body>
</html>
