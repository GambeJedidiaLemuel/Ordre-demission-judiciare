@extends('layouts.template')

@section('content')
    <div class="container-fluid py-4">
        <!-- Titre et retour à la liste -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark"><i class="bi bi-pencil-square me-2 text-primary"></i> Modifier l'association</h2>
            <a href="{{ route('assoc.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left-circle"></i> Retour à la liste
            </a>
        </div>

        <!-- Affichage des erreurs -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <!-- Formulaire de modification de l'association -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <form action="{{ route('assoc.update', $association->id) }}" method="POST" class="bg-white p-4 shadow-sm rounded">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="id_fonc" class="form-label">Fonctionnaire</label>
                        <select name="id_fonc" class="form-control form-control-sm" required>
                            @foreach($fonctionnaires as $f)
                                <option value="{{ $f->id }}" {{ $association->id_fonc == $f->id ? 'selected' : '' }}>
                                    {{ $f->nom }} {{ $f->prenom }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="id_prof" class="form-label">Profil</label>
                        <select name="id_prof" class="form-control form-control-sm" required>
                            @foreach($profils as $p)
                                <option value="{{ $p->id }}" {{ $association->id_prof == $p->id ? 'selected' : '' }}>
                                    {{ $p->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-outline-primary shadow-sm">Mettre à jour</button>
                        <a href="{{ route('assoc.index') }}" class="btn btn-outline-secondary shadow-sm">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
