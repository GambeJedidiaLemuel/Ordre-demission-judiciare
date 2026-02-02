@extends('layouts.template')

@section('content')
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Destinations</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('destinations.create') }}" class="btn btn-outline-primary shadow-sm">
                <i class="bi bi-plus-circle"></i> Nouvelle Destination
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Succès :</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <div class="app-card app-card-orders-table shadow-sm mb-5">
        <div class="app-card-body">
            <div class="table-responsive">
                @if ($destinations->isEmpty())
                    <div class="text-center p-4 text-muted">Aucune destination enregistrée.</div>
                @else
                    <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Adresse</th>
                                <th>Ville</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($destinations as $destination)
                                <tr>
                                    <td>{{ $destination->nom }}</td>
                                    <td>{{ $destination->adresse }}</td>
                                    <td>{{ $destination->ville }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('destinations.edit', $destination->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('destinations.destroy', $destination->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Confirmer la suppression de cette destination ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Supprimer">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>   
                @endif
            </div>
        </div>
    </div>
@endsection
