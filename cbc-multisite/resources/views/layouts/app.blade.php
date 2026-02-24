<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CBC</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<nav>
    <a href="{{ route('home') }}">Accueil</a>
    @auth
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    @else
        <a href="{{ route('login') }}">Connexion</a>
        <a href="{{ route('register') }}">Inscription</a>
    @endauth
</nav>

<hr>

@yield('content')

</body>
</html>
