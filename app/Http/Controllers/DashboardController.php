<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\Categorie;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\Visite;
use App\Models\Demande;
use App\Models\OrdreMission;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques principales pour les cartes du dashboard
        $stats = [
            'total_animaux'       => Animal::count(),
            'animaux_disponibles' => Animal::where('statut', 'disponible')->count(),
            'animaux_en_soin'     => Animal::where('statut', 'en_soin')->count(),
            'ventes_du_mois'      => Vente::whereMonth('date', now()->month)
                                          ->whereYear('date', now()->year)
                                          ->count(),
            'visites_a_venir'     => Visite::where('statut', 'confirmee')
                                           ->where('date', '>=', today())
                                           ->count(),
            'demandes_en_attente' => Demande::where('statut', 'recue')->count(),
        ];

        // Données pour le graphique camembert (animaux par catégorie)
        $categories  = Categorie::withCount('animaux')->get();
        $chartLabels = $categories->pluck('nom');
        $chartData   = $categories->pluck('animaux_count');

        // Produits dont le stock est sous le seuil d'alerte
        $alertesStock = Produit::all()->filter(fn($p) => $p->estStockBas());

        // Prochaines visites confirmées
        $prochainesVisites = Visite::where('statut', 'confirmee')
                                   ->where('date', '>=', today())
                                   ->orderBy('date')
                                   ->take(5)
                                   ->get();

        // Dernières ventes enregistrées
        $ventesRecentes = Vente::with('client', 'animal', 'produit')
                               ->latest()
                               ->take(5)
                               ->get();

        // Missions planifiées pour les prochains jours
        $prochainsMissions = OrdreMission::with('responsable', 'animal')
                                         ->where('statut', 'planifie')
                                         ->orderBy('date_prevue')
                                         ->take(5)
                                         ->get();

        return view('admin.dashboard', compact(
            'stats', 'chartLabels', 'chartData',
            'alertesStock', 'prochainesVisites',
            'ventesRecentes', 'prochainsMissions'
        ));
    }
}