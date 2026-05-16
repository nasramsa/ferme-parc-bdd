<?php
// routes/web.php

use App\Http\Controllers\AnimalController;
use App\Http\Controllers\SoinController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\MouvementStockController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\VisiteController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\OrdreMissionController;
use App\Http\Controllers\EspeceController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\VitrineController;
use Illuminate\Support\Facades\Route;

// =============================================
// VITRINE PUBLIQUE — sans connexion requise
// =============================================
Route::get('/', [VitrineController::class, 'accueil'])->name('accueil');
Route::get('/nos-animaux', [VitrineController::class, 'animaux'])->name('vitrine.animaux');
Route::get('/nos-animaux/{animal}', [VitrineController::class, 'showAnimal'])->name('vitrine.animal');
Route::get('/contact', [VitrineController::class, 'contact'])->name('vitrine.contact');
Route::post('/contact', [VitrineController::class, 'envoyerContact'])->name('vitrine.contact.send');

// =============================================
// ZONE PRIVÉE — connexion obligatoire
// =============================================
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ---- ANIMAUX ----
    // Accessibles à tous les connectés (admin, superviseur, vétérinaire)
    Route::resource('animaux', AnimalController::class);
    Route::patch('animaux/{animal}/statut', [AnimalController::class, 'updateStatut'])
         ->name('animaux.statut')
         ->middleware('role:admin|superviseur');
    Route::patch('animaux/{animal}/vitrine', [AnimalController::class, 'toggleVitrine'])
         ->name('animaux.vitrine')
         ->middleware('role:admin');
    Route::get('animaux/{animal}/pdf', [AnimalController::class, 'exportPdf'])
         ->name('animaux.pdf');

    // ---- MÉDIAS — galerie d'un animal ----
    Route::post('animaux/{animal}/medias', [MediaController::class, 'store'])
         ->name('animaux.medias.store')
         ->middleware('role:admin');
    Route::patch('medias/{media}/principale', [MediaController::class, 'setPrincipale'])
         ->name('medias.principale')
         ->middleware('role:admin');
    Route::delete('medias/{media}', [MediaController::class, 'destroy'])
         ->name('medias.destroy')
         ->middleware('role:admin');

    // ---- SOINS ----
    // Admin et vétérinaire uniquement
    Route::resource('soins', SoinController::class)
         ->middleware('role:admin|veterinaire');

    // ---- STOCK ----
    // Admin et superviseur uniquement
    Route::resource('produits', ProduitController::class)
         ->middleware('role:admin|superviseur');
    Route::resource('mouvements', MouvementStockController::class)
         ->middleware('role:admin|superviseur');

    // ---- VENTES ----
    // Admin et superviseur uniquement
    Route::resource('ventes', VenteController::class)
         ->middleware('role:admin|superviseur');

    // ---- VISITES ----
    // Admin et superviseur peuvent voir et créer
    Route::resource('visites', VisiteController::class)
         ->middleware('role:admin|superviseur');
    Route::patch('visites/{visite}/confirmer', [VisiteController::class, 'confirmer'])
         ->name('visites.confirmer')
         ->middleware('role:admin');
    Route::patch('visites/{visite}/annuler', [VisiteController::class, 'annuler'])
         ->name('visites.annuler')
         ->middleware('role:admin|superviseur');
    Route::patch('visites/{visite}/effectuee', [VisiteController::class, 'marquerEffectuee'])
         ->name('visites.effectuee')
         ->middleware('role:admin');
    Route::get('visites/planning/pdf', [VisiteController::class, 'exportPlanningPdf'])
         ->name('visites.planning.pdf')
         ->middleware('role:admin');

    // ---- DEMANDES ----
    // Admin et superviseur
    Route::resource('demandes', DemandeController::class)
         ->middleware('role:admin|superviseur');
    Route::patch('demandes/{demande}/prendre-en-charge', [DemandeController::class, 'prendreEnCharge'])
         ->name('demandes.prendreEnCharge')
         ->middleware('role:admin|superviseur');
    Route::patch('demandes/{demande}/cloturer', [DemandeController::class, 'cloturer'])
         ->name('demandes.cloturer')
         ->middleware('role:admin');

    // ---- ORDRES DE MISSION ----
    // Admin uniquement
    Route::resource('missions', OrdreMissionController::class)
         ->middleware('role:admin');
    Route::patch('missions/{mission}/effectuee', [OrdreMissionController::class, 'marquerEffectue'])
         ->name('missions.effectuee')
         ->middleware('role:admin');

    // ---- RÉFÉRENTIEL : Espèces & Races ----
    // Admin uniquement
    Route::resource('especes', EspeceController::class)
         ->middleware('role:admin');

    // ---- EMPLOYÉS ----
    Route::resource('employes', EmployeController::class)
         ->middleware('role:admin');

    // ---- UTILISATEURS ----
    Route::resource('users', UserController::class)
         ->middleware('role:admin');

    // ---- NOTIFICATIONS ----
    Route::get('/notifications', function () {
        $notifications = auth()->user()->notifications()->paginate(20);
        auth()->user()->unreadNotifications->markAsRead();
        return view('admin.notifications', compact('notifications'));
    })->name('notifications');
});

require __DIR__.'/auth.php';