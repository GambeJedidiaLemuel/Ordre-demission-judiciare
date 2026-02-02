@extends('layouts.template')
@section('content')
    <div class="container-fluid py-4">
        <!-- Titre et retour à la liste -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark"><i class="bi bi-briefcase me-2 text-primary"></i> Modifier le Type de Mission</h2>
            <a href="{{ route('typemissions.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left-circle"></i> Retour à la liste
            </a>
        </div>

        <!-- Affichage des erreurs -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <!-- Formulaire de modification du type de mission -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <form action="{{ route('typemissions.update', $typemission->id) }}" method="POST" class="bg-white p-4 shadow-sm rounded">
                    @csrf
                    @method('PUT')

                    <fieldset>
                        <legend class="text-primary fs-5 mb-3">Informations</legend>

                        <div class="mb-3">
                            <label for="libelle" class="form-label">Libellé</label>
                            <input type="text" name="libelle" class="form-control" value="{{ old('libelle', $typemission->libelle) }}" required>
                        </div>
                    </fieldset>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-outline-primary shadow-sm">Mettre à jour</button>
                        <a href="{{ route('typemissions.index') }}" class="btn btn-outline-secondary shadow-sm">Retour</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
