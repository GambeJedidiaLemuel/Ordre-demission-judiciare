<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FonctionnairesImport;
use App\Models\Fonctionnaire;


class FonctionnaireController extends Controller
{
    public function import(Request $request){

    Excel::import(new FonctionnairesImport, $request->file('file'));
    return redirect()->back()->with('success', 'Importation réussie');
  }
public function index(Request $request)
{
    $query = Fonctionnaire::query(); // JE PREPARE LA  requête

    if ($request->filled('search')) {
        $search = $request->input('search');
        $query->where('nom', 'like', "%$search%")->orWhere('numsomme', 'like', "%$search%");
    }

    $fonctionnaires = $query->get(); // J EXECUTE LA REQUETTE
    return view('fonctionnaires.index', compact('fonctionnaires'));
}


    public function create()
    {
        return view('fonctionnaires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'numsomme' => 'required|unique:fonctionnaires,numsomme',
            'grade' => 'required',
        ]);

        Fonctionnaire::create($request->all());
        return redirect()->route('fonctionnaires.index')->with('success', 'Fonctionnaire ajouté.');
    }

      public function edit(Fonctionnaire $fonctionnaire)
    {
        return view('fonctionnaires.edit', compact('fonctionnaire'));
    }

    public function update(Request $request, Fonctionnaire $fonctionnaire)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'numsomme' => 'required|unique:fonctionnaires,numsomme,' . $fonctionnaire->id,
            'grade' => 'required',
        ]);

        $fonctionnaire->update($request->all());
        return redirect()->route('fonctionnaires.index')->with('success', 'Fonctionnaire modifié.');
    }

    public function destroy(Fonctionnaire $fonctionnaire)
    {
        $fonctionnaire->delete();
        return redirect()->route('fonctionnaires.index')->with('success', 'Fonctionnaire supprimé.');}

}
