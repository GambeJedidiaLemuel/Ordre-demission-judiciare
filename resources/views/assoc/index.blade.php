@extends('layouts.template')

@section('content')
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Associations Fonctionnaire ↔ Profil</h1>
        </div>
        <div class="col-auto">
            <a href="{{ route('assoc.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-plus-circle me-1"></i> Nouvelle Association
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
                @if ($associations->isEmpty())
                    <div class="text-center p-4 text-muted">Aucune association enregistrée.</div>
                @else
                    <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Fonctionnaire</th>
                                <th>Profil</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($associations as $a)
                                <tr>
                                    <td>{{ $a->id }}</td>
                                    <td>{{ \App\Models\Fonctionnaire::find($a->id_fonc)?->nom ?? 'N/A' }}</td>
                                    <td>{{ \App\Models\Profil::find($a->id_prof)?->libelle ?? 'N/A' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('assoc.edit', $a->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Modifier">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form action="{{ route('assoc.destroy', $a->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette association ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="bi bi-trash"></i>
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
