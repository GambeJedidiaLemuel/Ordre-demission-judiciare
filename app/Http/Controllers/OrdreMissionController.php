<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Ordremission;
use App\Models\Fonctionnaire;
use App\Models\Destination;
use App\Models\Typemission;

class OrdreMissionController extends Controller
{
   public function index(Request $request)
{
    $query = Ordremission::with(['fonctionnaire', 'destination', 'typemission']);

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where('num_ordre', 'like', "%$search%") ->orWhereHas('fonctionnaire', function ($q) use ($search) {
                  $q->where('nom', 'like', "%$search%")
                    ->orWhere('prenom', 'like', "%$search%");
              });}

    $ordres = $query->get();
    return view('ordremissions.index', compact('ordres'));
}


public function create()
{
    $fonctionnaires = Fonctionnaire::all();
    $destinations = Destination::all();
    $typemissions = Typemission::all();

    return view('ordremissions.create', compact('fonctionnaires', 'destinations', 'typemissions'));
}

public function store(Request $request)
{
    $request->validate([
        'num_ordre' => 'required',
        'id_fonctionnaire' => 'required',
        'id_destination' => 'required',
        'id_typemission' => 'required',
        'date_aller' => 'required|date',
        'date_retour' => 'required|date',
    ]);

    Ordremission::create($request->all());
    return redirect()->route('ordremissions.index')->with('success', 'Ordre de mission créé.');
}

public function edit(Ordremission $ordremission)
{
    $fonctionnaires = Fonctionnaire::all();
    $destinations = Destination::all();
    $typemissions = Typemission::all();

    return view('ordremissions.edit', compact('ordremission', 'fonctionnaires', 'destinations', 'typemissions'));
}

public function update(Request $request, Ordremission $ordremission)
{
    $request->validate([
        'num_ordre' => 'required',
        'id_fonctionnaire' => 'required',
        'id_destination' => 'required',
        'id_typemission' => 'required',
        'date_aller' => 'required|date',
        'date_retour' => 'required|date',
    ]);

    $ordremission->update($request->all());
    return redirect()->route('ordremissions.index')->with('success', 'Ordre de mission mis à jour.');
}

public function destroy(Ordremission $ordremission)
{
    $ordremission->delete();
    return redirect()->route('ordremissions.index')->with('success', 'Ordre de mission supprimé.');
}

public function print($id)
{
    $ordre = Ordremission::with(['fonctionnaire', 'destination', 'typemission'])->findOrFail($id);
    $pdf = Pdf::loadView('ordremissions.pdf', compact('ordre'))->setPaper('A4','portrait');
    return $pdf->download('OrdreMission_'.$ordre->nom.'.pdf');
}
}
