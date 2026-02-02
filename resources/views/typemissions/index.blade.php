@extends('layouts.template')

@section('content')
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Types de Missions</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('typemissions.create') }}" class="btn btn-outline-primary shadow-sm">
                <i class="bi bi-plus-circle"></i> Nouveau Type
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

    {{-- Carte contenant le tableau --}}
    <div class="app-card app-card-orders-table shadow-sm mb-5">
        <div class="app-card-body">
            <div class="table-responsive">
                <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type de mission</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($types as $type)
                            <tr>
                                <td>{{ $type->id }}</td>
                                <td>{{ $type->libelle }}</td>
                                <td class="text-end">
                                    <a href="{{ route('typemissions.edit', $type->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('typemissions.destroy', $type->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Confirmer la suppression de ce type de mission ?');">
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
                                <td colspan="3" class="text-center text-muted">Aucun type de mission disponible.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
