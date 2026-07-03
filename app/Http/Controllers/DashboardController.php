<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\Visite;
use App\Models\Demande;
use App\Models\OrdreMission;
use App\Models\Soin;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $isFinancialAdmin = auth()->user()->hasAnyRole(['admin', 'superviseur']);

        // Stats principales
        $stats = [
            'total_animaux'       => Animal::count(),
            'animaux_disponibles' => Animal::where('statut', 'disponible')->count(),
            'animaux_en_soin'     => Animal::where('statut', 'en_soin')->count(),
            'ventes_du_mois'      => $isFinancialAdmin ? Vente::whereMonth('date', now()->month)
                                          ->whereYear('date', now()->year)->count() : 0,
            'revenu_du_mois'      => $isFinancialAdmin ? Vente::whereMonth('date', now()->month)
                                          ->whereYear('date', now()->year)
                                          ->sum(DB::raw('prix * quantite')) : 0,
            'visites_a_venir'     => Visite::where('statut', 'confirmee')
                                           ->where('date', '>=', today())->count(),
            'demandes_en_attente' => Demande::where('statut', 'recue')->count(),
            'soins_du_mois'       => Soin::whereMonth('date', now()->month)
                                         ->whereYear('date', now()->year)->count(),
        ];

        // Graphique 1 — Animaux par catégorie (camembert)
        $animauxParCategorie = Categorie::withCount('animaux')
                                        ->having('animaux_count', '>', 0)
                                        ->get();

        // Graphique 2 — Ventes des 6 derniers mois (barres)
        $ventesParMois = collect();
        if ($isFinancialAdmin) {
            for ($i = 5; $i >= 0; $i--) {
                $date = now()->subMonths($i);
                $total = Vente::whereMonth('date', $date->month)
                              ->whereYear('date', $date->year)
                              ->sum(DB::raw('prix * quantite'));
                $ventesParMois->push([
                    'mois'  => $date->isoFormat('MMM'),
                    'total' => $total,
                ]);
            }
        }

        // Graphique 3 — Soins par type (barres horizontales)
        $soinsParType = Soin::select('type_intervention', DB::raw('count(*) as total'))
                            ->groupBy('type_intervention')
                            ->get();

        // Alertes stock
        $alertesStock = Produit::all()->filter(fn($p) => $p->estStockBas());

        // Prochaines visites
        $prochainesVisites = Visite::where('statut', 'confirmee')
                                   ->where('date', '>=', today())
                                   ->orderBy('date')
                                   ->take(5)->get();

        // Dernières ventes
        $ventesRecentes = $isFinancialAdmin ? Vente::with('client', 'animal', 'produit')
                               ->latest()->take(5)->get() : collect();

        // Missions planifiées
        $prochainsMissions = OrdreMission::with('responsable', 'animal')
                                         ->where('statut', 'planifie')
                                         ->orderBy('date_prevue')
                                         ->take(5)->get();

        // Derniers soins (visible admin + vétérinaire)
        $soinsRecents = Soin::with('animal.espece', 'user')
                            ->latest()
                            ->take(8)
                            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'animauxParCategorie',
            'ventesParMois',
            'soinsParType',
            'alertesStock',
            'prochainesVisites',
            'ventesRecentes',
            'prochainsMissions',
            'soinsRecents'
        ));
    }
}