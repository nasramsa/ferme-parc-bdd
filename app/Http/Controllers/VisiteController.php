<?php
// app/Http/Controllers/VisiteController.php

namespace App\Http\Controllers;

use App\Models\Visite;
use App\Mail\VisiteEnregistree;
use App\Mail\VisiteConfirmee;
use App\Notifications\NouvelleDemandeVisite;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\ActivityLog;

class VisiteController extends Controller
{
    public function index()
    {
        $visites = Visite::with('user')->latest()->paginate(15);

        return view('admin.visites.index', compact('visites'));
    }

    public function create()
    {
        return view('admin.visites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom_groupe'       => 'required|string|max:150',
            'type_visiteur'    => 'required|in:scolaire,famille,groupe,formation,entreprise',
            'date'             => 'required|date|after:today',
            'nombre_personnes' => 'required|integer|min:1',
            'email_contact'    => 'nullable|email',
        ]);

        $visite = Visite::create([
            ...$validated,
            'statut'  => 'en_attente',
            'user_id' => Auth::id(),
        ]);

        // Notifie tous les admins d'une nouvelle demande de visite
        User::role('admin')->each(fn($admin) => $admin->notify(new NouvelleDemandeVisite($visite)));

        // Email de confirmation au groupe si email fourni
        if ($visite->email_contact) {
            Mail::to($visite->email_contact)->send(new VisiteEnregistree($visite));
        }

        ActivityLog::log('created', "Visite enregistrée : {$visite->nom_groupe}", 'Visite', $visite->id);

        return redirect()->route('admin.visites.index')
                         ->with('success', 'Demande de visite enregistrée.');
    }

    public function show(Visite $visite)
    {
        return view('admin.visites.show', compact('visite'));
    }

    public function edit(Visite $visite)
    {
        return view('admin.visites.edit', compact('visite'));
    }

    public function update(Request $request, Visite $visite)
    {
        $validated = $request->validate([
            'nom_groupe'       => 'required|string|max:150',
            'type_visiteur'    => 'required|in:scolaire,famille,groupe,formation,entreprise',
            'date'             => 'required|date',
            'nombre_personnes' => 'required|integer|min:1',
            'email_contact'    => 'nullable|email',
        ]);

        $visite->update($validated);

        return redirect()->route('admin.visites.show', $visite)
                         ->with('success', 'Visite mise à jour.');
    }

    public function destroy(Visite $visite)
    {
        $visiteId = $visite->id;
        $nom = $visite->nom_groupe;
        $visite->delete();

        ActivityLog::log('deleted', "Visite supprimée : {$nom}", 'Visite', $visiteId);

        return redirect()->route('admin.visites.index')
                         ->with('success', 'Visite supprimée.');
    }

    public function confirmer(Visite $visite)
    {
        $visite->confirmer();

        if ($visite->email_contact) {
            Mail::to($visite->email_contact)->send(new VisiteConfirmee($visite));
        }

        ActivityLog::log('updated', "Visite confirmée : {$visite->nom_groupe}", 'Visite', $visite->id);

        return back()->with('success', 'Visite confirmée — email envoyé.');
    }

    public function annuler(Visite $visite)
    {
        $visite->annuler();

        ActivityLog::log('updated', "Visite annulée : {$visite->nom_groupe}", 'Visite', $visite->id);

        return back()->with('success', 'Visite annulée.');
    }

    public function marquerEffectuee(Visite $visite)
    {
        $visite->marquerEffectuee();

        ActivityLog::log('updated', "Visite effectuée : {$visite->nom_groupe}", 'Visite', $visite->id);

        return back()->with('success', 'Visite marquée comme effectuée.');
    }

    // Exporte le planning des visites confirmées à venir en PDF
    public function exportPlanningPdf()
    {
        $visites = Visite::where('statut', 'confirmee')
                         ->where('date', '>=', today())
                         ->orderBy('date')
                         ->get();

        $pdf = Pdf::loadView('admin.visites.planning-pdf', compact('visites'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('planning-visites-' . now()->format('Y-m') . '.pdf');
    }
}