<?php

namespace App\Http\Controllers;

use App\Models\Aprfo;
use App\Models\Fonctionnaire;
use App\Models\Profil;
use Illuminate\Http\Request;

class AprfoController extends Controller
{

    public function index()
    {
        $associations = Aprfo::all();
        return view('assoc.index', compact('associations'));
    }


    public function create()
    {
        return view('assoc.create', ['fonctionnaires' => Fonctionnaire::all(),'profils' => Profil::all()]);
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'id_fonc' => 'required|exists:fonctionnaires,id',
            'id_prof' => 'required|exists:profils,id',]);

        Aprfo::create($validated);
        return redirect()->route('assoc.index')->with('success', 'Association créée avec succès.');
    }

    public function edit($id)
    {
        $association = Aprfo::findOrFail($id);
        return view('assoc.edit', ['association' => $association,'fonctionnaires' => Fonctionnaire::all(),
            'profils' => Profil::all()]);
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'id_fonc' => 'required|exists:fonctionnaires,id',
            'id_prof' => 'required|exists:profils,id',]);

        $association = Aprfo::findOrFail($id);
        $association->update($validated);

        return redirect()->route('assoc.index')->with('success', 'Association mise à jour avec succès.');
    }

    public function destroy($id)
    {
        Aprfo::destroy($id);
        return back()->with('success', 'Association supprimée avec succès.');
    }
}
