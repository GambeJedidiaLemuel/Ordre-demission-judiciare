<?php

namespace App\Http\Controllers;

use App\Models\Fonctionnaire;
use App\Models\Profil;
use App\Models\Aprfo;
use App\Models\Destination;
use App\Models\TypeMission;
use App\Models\OrdreMission;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'fonctionnaires' => Fonctionnaire::count(),
            'profils' => Profil::count(),
            'associations' => Aprfo::count(),
            'destinations' => Destination::count(),
            'types_missions' => TypeMission::count(),
            'ordres_missions' => OrdreMission::count(),
        ];

        $titles = [
            'fonctionnaires' => 'Fonctionnaires',
            'profils' => 'Profils',
            'associations' => 'Associations',
            'destinations' => 'Destinations',
            'types_missions' => 'Types de Missions',
            'ordres_missions' => 'Ordres de Mission',
        ];

        return view('dashboard-content', compact('stats', 'titles'));
    }
}
