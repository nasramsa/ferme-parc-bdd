<?php
// app/Http/Controllers/DemandeController.php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActivityLog;

class DemandeController extends Controller
{
    public function index(Request $request)
    {
        $query = Demande::with('client', 'user', 'ordreMission');

        // Filtre par statut
        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $demandes = $query->latest('date_reception')->paginate(15);

        return view('admin.demandes.index', compact('demandes'));
    }

    public function create()
    {
        $clients = Client::orderBy('nom')->get();
        $types   = ['achat_animal', 'achat_produit', 'renseignement', 'formation', 'conseil', 'sur_commande'];

        return view('admin.demandes.create', compact('clients', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id'      => 'required|exists:clients,id',
            'type'           => 'required|in:achat_animal,achat_produit,renseignement,formation,conseil,sur_commande',
            'objet'          => 'required|string',
            'date_reception' => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        // La demande est assignée à l'utilisateur qui la saisit
        $demande = Demande::create([
            ...$validated,
            'statut'  => 'recue',
            'user_id' => Auth::id(),
        ]);

        ActivityLog::log('created', "Demande enregistrée : {$validated['type']} de {$demande->client->nom}", 'Demande', $demande->id);

        return redirect()->route('admin.demandes.index')
                         ->with('success', 'Demande enregistrée.');
    }

    public function show(Demande $demande)
    {
        $demande->load('client', 'user', 'ordreMission.responsable');

        return view('admin.demandes.show', compact('demande'));
    }

    public function edit(Demande $demande)
    {
        $clients = Client::orderBy('nom')->get();

        return view('admin.demandes.edit', compact('demande', 'clients'));
    }

    public function update(Request $request, Demande $demande)
    {
        $validated = $request->validate([
            'notes'  => 'nullable|string',
            'statut' => 'required|in:recue,en_cours,traitee,cloturee',
        ]);

        $demande->update($validated);

        return redirect()->route('admin.demandes.show', $demande)
                         ->with('success', 'Demande mise à jour.');
    }

    public function destroy(Demande $demande)
    {
        $demandeId = $demande->id;
        $clientNom = $demande->client->nom;
        $type = $demande->type;
        $demande->delete();

        ActivityLog::log('deleted', "Demande supprimée : {$type} de {$clientNom}", 'Demande', $demandeId);

        return redirect()->route('admin.demandes.index')
                         ->with('success', 'Demande supprimée.');
    }

    public function prendreEnCharge(Demande $demande)
    {
        $demande->prendreEnCharge();

        ActivityLog::log('updated', "Demande prise en charge : {$demande->type} de {$demande->client->nom}", 'Demande', $demande->id);

        return back()->with('success', 'Demande prise en charge.');
    }

    public function cloturer(Demande $demande)
    {
        $demande->cloturer();

        ActivityLog::log('updated', "Demande clôturée : {$demande->type} de {$demande->client->nom}", 'Demande', $demande->id);

        return back()->with('success', 'Demande clôturée.');
    }
}