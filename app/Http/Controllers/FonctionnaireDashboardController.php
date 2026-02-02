<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Ordremission;

class FonctionnaireDashboardController extends Controller
{
    public function index()
    {
        $fonctionnaire = Auth::guard('fonctionnaire')->user();
        return view('fonctionnaire.dashboard', compact('fonctionnaire'));
    }

    public function profil()
    {
        $fonctionnaire = Auth::guard('fonctionnaire')->user();
        return view('fonctionnaire.profil', compact('fonctionnaire'));
    }

    public function ordres()
    {
        $fonctionnaire = Auth::guard('fonctionnaire')->user();
        $ordres = Ordremission::where('id_fonctionnaire', $fonctionnaire->id)->with(['destination', 'typemission'])->get();
        return view('fonctionnaire.ordres', compact('ordres'));
    }

    public function download($id)
    {
        $fonctionnaire = Auth::guard('fonctionnaire')->user();
        $ordre = Ordremission::where('id', $id)->where('id_fonctionnaire', $fonctionnaire->id)->firstOrFail();
        $pdf = Pdf::loadView('ordremissions.pdf', compact('ordre'))->setPaper('A4','portrait');
        return $pdf->download('OrdreMission_'.$ordre->num_ordre.'.pdf');
    }
}
