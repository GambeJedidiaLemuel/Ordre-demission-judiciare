@extends('layouts.template')

@section('content')
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Liste des Fonctionnaires</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('fonctionnaires.create') }}" class="btn btn-outline-primary shadow-sm">
                <i class="bi bi-plus-circle"></i> Nouveau Fonctionnaire
            </a>
        </div>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Succès :</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    {{-- Barre de recherche --}}
    <form action="{{ route('fonctionnaires.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Rechercher par nom ou numéro de somme..." value="{{ request('search') }}">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
            <a href="{{ route('fonctionnaires.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i></a>
        </div>
    </form>

    {{-- Carte principale --}}
    <div class="app-card app-card-orders-table shadow-sm mb-5">
        <div class="app-card-body">

            {{-- Formulaire d'import --}}
            <form action="{{ route('fonctionnaires.import') }}" method="POST" enctype="multipart/form-data" class="row g-3 align-items-center mb-4">
                @csrf
                <div class="col-md-8">
                    <label for="file" class="form-label">Importer un fichier Excel</label>
                    <input type="file" name="file" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-success btn-sm w-100">Importer</button>
                </div>
            </form>

            {{-- Tableau des fonctionnaires --}}
            <div class="table-responsive">
                <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Numéro Somme</th>
                            <th>Grade</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($fonctionnaires as $fonctionnaire)
                            <tr>
                                <td>{{ $fonctionnaire->nom }}</td>
                                <td>{{ $fonctionnaire->prenom }}</td>
                                <td>{{ $fonctionnaire->numsomme }}</td>
                                <td>{{ $fonctionnaire->grade }}</td>
                                <td class="text-end">
                                    <a href="{{ route('fonctionnaires.edit', $fonctionnaire->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('fonctionnaires.destroy', $fonctionnaire->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Supprimer ce fonctionnaire ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Aucun fonctionnaire trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
