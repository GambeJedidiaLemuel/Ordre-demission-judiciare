@extends('layouts.template')

@section('content')
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Gestion des Profils</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('profils.create') }}" class="btn btn-outline-primary shadow-sm">
                <i class="bi bi-plus-circle"></i> Nouveau Profil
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

    {{-- Carte principale --}}
    <div class="app-card app-card-orders-table shadow-sm mb-5">
        <div class="app-card-body">

            {{-- Tableau des profils --}}
            <div class="table-responsive">
                <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libellé</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($profils as $profil)
                            <tr>
                                <td>{{ $profil->id }}</td>
                                <td>{{ $profil->libelle }}</td>
                                <td class="text-end">
                                    <a href="{{ route('profils.edit', $profil->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('profils.destroy', $profil->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Confirmer la suppression de ce profil ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-primary" title="Supprimer">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Aucun profil trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
@endsection
