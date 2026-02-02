@extends('layout.templates')

@section('content')
<div class="container mx-auto p-6 bg-white rounded shadow-md max-w-lg">
    <h2 class="text-3xl font-semibold mb-6 border-b pb-2">Mon Profil</h2>

    <div class="flex items-center mb-8">
        <img
            src="https://ui-avatars.com/api/?name={{ urlencode($fonctionnaire->prenom . ' ' . $fonctionnaire->nom) }}&background=4CAF50&color=fff&size=100&rounded=true"
            alt="Avatar de {{ $fonctionnaire->prenom }} {{ $fonctionnaire->nom }}"
            class="w-24 h-24 rounded-full mr-6 border-2 border-green-600"
        />
        <div>
            <h3 class="text-xl font-bold">{{ $fonctionnaire->nom }} {{ $fonctionnaire->prenom }}</h3>
            <p class="text-gray-600">{{ $fonctionnaire->grade }}</p>
        </div>
    </div>

    <div class="space-y-4 text-gray-700">
        <div>
            <span class="font-semibold text-gray-900">Numéro de Somme :</span>
            <span>{{ $fonctionnaire->numsomme }}</span>
        </div>
        <div>
            <span class="font-semibold text-gray-900">Grade :</span>
            <span>{{ $fonctionnaire->grade }}</span>
        </div>
    
    </div>

    <div class="mt-8">
        <a href="{{ route('fonctionnaire.dashboard') }}" class="inline-block bg-green-600 text-white px-5 py-2 rounded hover:bg-green-700 transition">
            Retour au tableau de bord
        </a>
    </div>
</div>
@endsection
