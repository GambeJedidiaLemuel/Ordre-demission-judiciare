@extends('layouts.template')

@section('content')

    {{-- Titre + Bouton Ajouter --}}
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Liste des Ordres de Mission</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('ordremissions.create') }}" class="btn btn-outline-success shadow-sm">
                <i class="bi bi-plus-circle"></i> Créer un nouvel ordre
            </a>
        </div>
    </div>

    {{-- Message de succès --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Succès :</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Barre de recherche --}}
    <form action="{{ route('ordremissions.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Rechercher par numéro d'ordre ou nom" value="{{ request('search') }}">
            <button class="btn btn-outline-success" type="submit"><i class="bi bi-search"></i></button>
            <a href="{{ route('ordremissions.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
        </div>
    </form>

    {{-- Carte principale --}}
    <div class="app-card app-card-orders-table shadow-sm mb-5">
        <div class="app-card-body">
            <div class="table-responsive">
                <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Fonctionnaire</th>
                            <th>Destination</th>
                            <th>Mission</th>
                            <th>Date Aller</th>
                            <th>Date Retour</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($ordres as $ordre)
                            <tr>
                                <td>{{ $ordre->num_ordre }}</td>
                                <td>{{ $ordre->fonctionnaire->nom }} {{ $ordre->fonctionnaire->prenom }}</td>
                                <td>{{ $ordre->destination->nom }}</td>
                                <td>{{ $ordre->typemission->libelle }}</td>
                                <td>{{ \Carbon\Carbon::parse($ordre->date_aller)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($ordre->date_retour)->format('d/m/Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('ordremissions.edit', $ordre->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>mod
                                    </a>
                                    <form action="{{ route('ordremissions.destroy', $ordre->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet ordre ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-primary me-1" title="Supprimer">
                                            <i class="bi bi-trash"></i>suppr
                                        </button>
                                    </form>
                                    <a href="{{ route('ordremissions.print', $ordre->id) }}" class="btn btn-sm btn-outline-primary" title="Télécharger PDF">
                                        <i class="bi bi-download"></i>tel
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">Aucun ordre de mission enregistré.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
