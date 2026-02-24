@extends('layouts.app')

@section('title', 'Contact CBC')

@section('content')
<h2>Contact CBC</h2>

<p>Siège principal – Ouagadougou</p>
<p>Email : siege@cbc.com | Téléphone : +226 25 00 00 00</p>

<p>Annexe – Bobo-Dioulasso</p>
<p>Email : annexe@cbc.com | Téléphone : +226 20 00 00 00</p>

<!-- Formulaire de contact -->
@if(session('success'))
    <div style="color:green; margin-bottom:10px;">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('contact.send') }}">
    @csrf
    <input type="text" name="name" placeholder="Votre nom" value="{{ old('name') }}" required>
    @error('name') <div style="color:red;">{{ $message }}</div> @enderror

    <input type="email" name="email" placeholder="Votre email" value="{{ old('email') }}" required>
    @error('email') <div style="color:red;">{{ $message }}</div> @enderror

    <textarea name="message" placeholder="Votre message" required>{{ old('message') }}</textarea>
    @error('message') <div style="color:red;">{{ $message }}</div> @enderror

    <button type="submit">Envoyer</button>
</form>
@endsection
