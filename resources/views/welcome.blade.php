@extends('layouts.cbc')

@section('content')
<div class="text-center mt-16">
    <h2 class="text-4xl font-bold mb-4 text-var(--cbc-blue)">Bienvenue sur le CBC Multi-site</h2>
    <p class="text-gray-700 mb-8">Découvrez nos services et gérez vos comptes facilement.</p>
    <div class="flex justify-center gap-4">
        <a href="{{ route('login') }}" class="btn-cbc">Connexion</a>
        <a href="{{ route('register') }}" class="btn-outline-cbc">Inscription</a>
    </div>
</div>
@endsection
