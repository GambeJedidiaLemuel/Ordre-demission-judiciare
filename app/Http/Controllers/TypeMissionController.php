<?php

namespace App\Http\Controllers;
use App\Models\Typemission;
use Illuminate\Http\Request;

class TypeMissionController extends Controller
{
    public function index()
    {
        $types = Typemission::all();
        return view('typemissions.index', compact('types'));
    }

    public function create()
    {
        return view('typemissions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
        ]);

        Typemission::create($request->all());
        return redirect()->route('typemissions.index')->with('success', 'Type de mission ajouté.');
    }

    public function edit(Typemission $typemission)
    {
        return view('typemissions.edit', compact('typemission'));
    }

    public function update(Request $request, Typemission $typemission)
    {
        $request->validate([
            'libelle' => 'required|string|max:255',
        ]);

        $typemission->update($request->all());
        return redirect()->route('typemissions.index')->with('success', 'Type de mission modifié.');
    }

    public function destroy(Typemission $typemission)
    {
        $typemission->delete();
        return redirect()->route('typemissions.index')->with('success', 'Type de mission supprimé.');
    }
}
