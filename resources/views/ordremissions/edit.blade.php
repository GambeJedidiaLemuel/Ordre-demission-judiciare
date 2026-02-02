@extends('layouts.template')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">
                <i class="bi bi-pencil-square me-2 text-warning"></i> Modifier l'Ordre de Mission
            </h2>
            <a href="{{ route('ordremissions.index') }}" class="btn btn-outline-secondary shadow-sm">
                <i class="bi bi-arrow-left-circle"></i> Retour à la liste
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form action="{{ route('ordremissions.update', $ordremission->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <fieldset>
                        <legend class="text-primary mb-4">Informations de la mission</legend>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="num_ordre" class="form-label">Numéro d'ordre</label>
                                <input type="text" name="num_ordre" class="form-control" value="{{ old('num_ordre', $ordremission->num_ordre) }}" required>
                                @error('num_ordre')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="id_fonctionnaire" class="form-label">Fonctionnaire</label>
                                <select name="id_fonctionnaire" class="form-select" required>
                                    <option value="">Sélectionner un fonctionnaire</option>
                                    @foreach($fonctionnaires as $fonctionnaire)
                                        <option value="{{ $fonctionnaire->id }}" {{ old('id_fonctionnaire', $ordremission->id_fonctionnaire) == $fonctionnaire->id ? 'selected' : '' }}>
                                            {{ $fonctionnaire->nom }} {{ $fonctionnaire->prenom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_fonctionnaire')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="id_destination" class="form-label">Destination</label>
                                <select name="id_destination" class="form-select" required>
                                    <option value="">Sélectionner une destination</option>
                                    @foreach($destinations as $destination)
                                        <option value="{{ $destination->id }}" {{ old('id_destination', $ordremission->id_destination) == $destination->id ? 'selected' : '' }}>
                                            {{ $destination->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_destination')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="id_typemission" class="form-label">Type de mission</label>
                                <select name="id_typemission" class="form-select" required>
                                    <option value="">Sélectionner un type de mission</option>
                                    @foreach($typemissions as $typemission)
                                        <option value="{{ $typemission->id }}" {{ old('id_typemission', $ordremission->id_typemission) == $typemission->id ? 'selected' : '' }}>
                                            {{ $typemission->libelle }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_typemission')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="date_aller" class="form-label">Date de départ</label>
                                <input type="date" name="date_aller" class="form-control" value="{{ old('date_aller', $ordremission->date_aller) }}" required>
                                @error('date_aller')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date_retour" class="form-label">Date de retour</label>
                                <input type="date" name="date_retour" class="form-control" value="{{ old('date_retour', $ordremission->date_retour) }}" required>
                                @error('date_retour')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </fieldset>

                    <div class="text-end">
                        <button type="submit" class="btn btn-warning shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
