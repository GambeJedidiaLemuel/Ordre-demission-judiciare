@extends('layout.templates')

@section('content')
    <h2 class="text-xl font-bold">Bienvenue {{ $fonctionnaire->nom }} {{ $fonctionnaire->prenom }}</h2>
    <hr class="my-4">
    <ul>
        <li><a href="{{ route('fonctionnaire.profiles') }}">Mon Profil</a></li>
        <li><a href="{{ route('fonctionnaire.ordres') }}">Mes Ordres de Mission</a></li>
        
    </ul>
@endsection
