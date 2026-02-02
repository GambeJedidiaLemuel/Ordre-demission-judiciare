<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Fonctionnaire;

class FonctionnaireAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('fonctionnaire.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
        ]);

        
        $fonctionnaire = Fonctionnaire::where('nom', $request->nom)->where('prenom', $request->prenom)->first();

        if ($fonctionnaire) {
           
            Auth::guard('fonctionnaire')->login($fonctionnaire);

            return redirect()->route('fonctionnaire.dashboard');
        }

        return back()->withErrors(['nom' => 'Identifiants invalides.']);
    }

    public function logout()
    {
        Auth::guard('fonctionnaire')->logout();
        return redirect()->route('fonctionnaire.login');
    }
}
