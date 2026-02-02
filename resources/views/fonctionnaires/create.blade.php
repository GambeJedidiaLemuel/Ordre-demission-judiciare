@extends('layouts.template')

@section('content')
    <div class="container-fluid py-4">
        <!-- Titre et retour à la liste -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark"><i class="bi bi-person-plus me-2 text-primary"></i> Ajouter un Fonctionnaire</h2>
            <a href="{{ route('fonctionnaires.index') }}" class="btn btn-outline-secondary shadow-sm">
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

        <!-- Formulaire d'ajout de fonctionnaire -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <form action="{{ route('fonctionnaires.store') }}" method="POST" class="bg-white p-4 shadow-sm rounded">
                    @csrf

                    <fieldset>
                        <legend class="text-primary fs-5 mb-3">Informations Personnelles</legend>

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="numsomme" class="form-label">Numéro Somme</label>
                            <input type="text" name="numsomme" id="numsomme" class="form-control" value="{{ old('numsomme') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="grade" class="form-label">Grade</label>
                            <input type="text" name="grade" id="grade" class="form-control" value="{{ old('grade') }}" required>
                        </div>
                    </fieldset>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-outline-success shadow-sm">Ajouter</button>
                        <a href="{{ route('fonctionnaires.index') }}" class="btn btn-outline-secondary shadow-sm">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
