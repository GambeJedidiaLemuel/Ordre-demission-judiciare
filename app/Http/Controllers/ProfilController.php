<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $profils = Profil::all();
        return view('profils.index', compact('profils'));
    }

    public function create()
    {
        return view('profils.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
        ]);

        Profil::create($request->all());
        return redirect()->route('profils.index')->with('success', 'Profil ajouté avec succès.');
    }
     public function edit(Profil $profil)
    {
        return view('profils.edit', compact('profil'));
    }
        public function update(Request $request, Profil $profil)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
        ]);

        $profil->update($request->all());
        return redirect()->route('profils.index')->with('success', 'Profil modifié avec succès.');
    }

   public function destroy(Profil $profil)
   {
    $profil->delete();
    return redirect()->route('profils.index')->with('success', 'Profil supprimé.');
   }
}
