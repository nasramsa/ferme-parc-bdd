<?php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Models\OrdreMission;

class AgendaController extends Controller
{
    public function index()
    {
        $visites  = Visite::whereIn('statut', ['en_attente', 'confirmee'])
                           ->where('date', '>=', now()->startOfMonth()->subMonths(2))
                           ->get();

        $missions = OrdreMission::whereIn('statut', ['planifie', 'en_cours'])
                                 ->where('date_prevue', '>=', now()->startOfMonth()->subMonths(2))
                                 ->with('responsable')
                                 ->get();

        return view('admin.agenda', compact('visites', 'missions'));
    }
}