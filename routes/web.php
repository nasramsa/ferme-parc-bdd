<?php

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
use App\Http\Controllers\ClientController;
use App\Http\Controllers\EspeceController;
use App\Http\Controllers\RaceController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\VitrineController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AProposController;
use App\Http\Controllers\GalerieController;
use App\Http\Controllers\ActivityLogController;

// =============================================
// VITRINE PUBLIQUE — sans connexion requise
// =============================================
Route::get('/', [VitrineController::class, 'accueil'])->name('accueil');
Route::get('/nos-animaux', [VitrineController::class, 'animaux'])->name('vitrine.animaux');
Route::get('/nos-animaux/{animal}', [VitrineController::class, 'showAnimal'])->name('vitrine.animal');
Route::get('/contact', [VitrineController::class, 'contact'])->name('vitrine.contact');
Route::post('/contact', [VitrineController::class, 'envoyerContact'])->name('vitrine.contact.send');
Route::get('/faq', [VitrineController::class, 'faq'])->name('vitrine.faq');
Route::get('/a-propos', [AProposController::class, 'vitrine'])->name('vitrine.apropos');
Route::get('/galerie', [GalerieController::class, 'vitrine'])->name('vitrine.galerie');

// Redirige /login vers /admin/login — le visiteur ne voit jamais la page de connexion
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

// =============================================
// AUTHENTIFICATION — préfixe /admin
// =============================================
Route::prefix('admin')->name('admin.')->group(function () {

    // Pages auth accessibles sans connexion
    //Route::middleware('guest')->group(function () {
        Route::get('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])
             ->name('login');
        Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
    //});

    Route::post('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])
         ->name('logout');

    // =============================================
    // ZONE PRIVÉE — connexion obligatoire
    // =============================================
    Route::middleware(['auth'])->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ---- ANIMAUX ----
        Route::resource('animaux', AnimalController::class)
              ->parameters(['animaux' => 'animal']);
        Route::patch('animaux/{animal}/statut', [AnimalController::class, 'updateStatut'])
             ->name('animaux.statut')
             ->middleware('role:admin|superviseur');
        Route::patch('animaux/{animal}/vitrine', [AnimalController::class, 'toggleVitrine'])
             ->name('animaux.vitrine')
             ->middleware('role:admin');
        Route::get('animaux/{animal}/pdf', [AnimalController::class, 'exportPdf'])
             ->name('animaux.pdf');

        Route::resource('categories', CategorieController::class)
               ->parameters(['categories' => 'categorie'])
               ->middleware('role:admin');

        // ---- MÉDIAS ----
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
        Route::resource('soins', SoinController::class)
             ->middleware('role:admin|veterinaire');

        // ---- PRODUITS & STOCK ----
        Route::resource('produits', ProduitController::class)
             ->middleware('role:admin|superviseur');
        Route::resource('mouvements', MouvementStockController::class)
             ->middleware('role:admin|superviseur');

        // ---- VENTES ----
        Route::resource('ventes', VenteController::class)
             ->middleware('role:admin|superviseur');
        Route::get('ventes/{vente}/facture-pdf', [VenteController::class, 'exportFacturePdf'])
             ->name('ventes.facture.pdf')
             ->middleware('role:admin|superviseur');

        // ---- CLIENTS ----
        Route::resource('clients', ClientController::class)
             ->middleware('role:admin|superviseur');

        // ---- VISITES ----
        Route::resource('visites', VisiteController::class)
             ->middleware('role:admin|superviseur');
        Route::patch('visites/{visite}/confirmer', [VisiteController::class, 'confirmer'])
             ->name('visites.confirmer')->middleware('role:admin');
        Route::patch('visites/{visite}/annuler', [VisiteController::class, 'annuler'])
             ->name('visites.annuler')->middleware('role:admin|superviseur');
        Route::patch('visites/{visite}/effectuee', [VisiteController::class, 'marquerEffectuee'])
             ->name('visites.effectuee')->middleware('role:admin');
        Route::get('visites/planning/pdf', [VisiteController::class, 'exportPlanningPdf'])
             ->name('visites.planning.pdf')->middleware('role:admin');

        // ---- DEMANDES ----
        Route::resource('demandes', DemandeController::class)
             ->middleware('role:admin|superviseur');
        Route::patch('demandes/{demande}/prendre-en-charge', [DemandeController::class, 'prendreEnCharge'])
             ->name('demandes.prendreEnCharge')->middleware('role:admin|superviseur');
        Route::patch('demandes/{demande}/cloturer', [DemandeController::class, 'cloturer'])
             ->name('demandes.cloturer')->middleware('role:admin');


        // ---- A PROPOS & GALERIE (back-office) ----

        Route::resource('apropos', AProposController::class)
             ->middleware('role:admin');
        Route::get('galerie', [GalerieController::class, 'index'])
             ->name('galerie.index')->middleware('role:admin');
        Route::get('galerie/create', [GalerieController::class, 'create'])
             ->name('galerie.create')->middleware('role:admin');
        Route::post('galerie', [GalerieController::class, 'store'])
             ->name('galerie.store')->middleware('role:admin');
        Route::delete('galerie/{galerie}', [GalerieController::class, 'destroy'])
             ->name('galerie.destroy')->middleware('role:admin');

        // ---- ORDRES DE MISSION ----
        Route::resource('missions', OrdreMissionController::class)
             ->middleware('role:admin');
        Route::patch('missions/{mission}/effectuee', [OrdreMissionController::class, 'marquerEffectue'])
             ->name('missions.effectuee')->middleware('role:admin');

        // ---- ESPÈCES ----
        Route::resource('especes', EspeceController::class)
             ->middleware('role:admin');
        // Races imbriquées dans une espèce
        Route::post('especes/{espece}/races', [RaceController::class, 'store'])
             ->name('especes.races.store')
             ->middleware('role:admin');
        Route::delete('especes/{espece}/races/{race}', [RaceController::class, 'destroy'])
             ->name('especes.races.destroy')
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
          Route::get('logs', [ActivityLogController::class, 'index'])
               ->name('logs.index')
               ->middleware('role:admin');
        // ---- FAQ (back-office) ----
        Route::resource('faqs', FaqController::class)->middleware('role:admin');

        // ---- AGENDA ----
        Route::get('/agenda', [AgendaController::class, 'index'])
             ->name('agenda')
             ->middleware('role:admin|superviseur');
    });
});