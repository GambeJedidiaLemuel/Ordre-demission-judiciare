@extends('layout.templates')

@section('content')
    <div class="row g-3 mb-4 align-items-center justify-content-between">
        <div class="col-auto">
            <h1 class="app-page-title mb-0">Mes Ordres de Mission</h1>
        </div>
    </div>

    @if (Session::get('success_message'))
        <div class="alert alert-success">{{ Session::get('success_message') }}</div>
    @endif

    @if (Session::get('error_message'))
        <div class="alert alert-danger">{{ Session::get('error_message') }}</div>
    @endif

    <div class="app-card app-card-orders-table shadow-sm mb-5">
        <div class="app-card-body">
            <div class="table-responsive">
                @if ($ordres->isEmpty())
                    <div class="text-center p-4 text-muted">Aucun ordre de mission disponible.</div>
                @else
                    <table class="table app-table-hover mb-0 text-left table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Numéro</th>
                                <th>Destination</th>
                                <th>Type de Mission</th>
                                <th>Dates</th>
                                <th class="text-center">Téléchargement</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ordres as $ordre)
                                <tr>
                                    <td>{{ $ordre->num_ordre }}</td>
                                    <td>{{ $ordre->destination->nom }}</td>
                                    <td>{{ $ordre->typemission->libelle }}</td>
                                    <td>{{ \Carbon\Carbon::parse($ordre->date_aller)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($ordre->date_retour)->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('fonctionnaire.ordres.download', $ordre->id) }}" class="btn btn-sm btn-outline-success">
                                            <i class="fa fa-download me-1"></i> Télécharger
                                        </a>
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
