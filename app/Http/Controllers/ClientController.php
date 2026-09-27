<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('contact', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('adresse', 'like', "%{$search}%");
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $clients = $query->orderBy('nom')->paginate(15);
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'     => 'required|string|max:255',
            'prenom'  => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:50',
            'email'   => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:255',
            'type'    => 'required|in:particulier,professionnel,etablissement',
            'notes'   => 'nullable|string',
        ]);

        Client::create($validated);

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client ajouté avec succès.');
    }

    public function show(Client $client)
    {
        $client->load(['ventes.animal', 'ventes.produit', 'demandes.ordreMission']);
        return view('admin.clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'nom'     => 'required|string|max:255',
            'prenom'  => 'nullable|string|max:255',
            'contact' => 'nullable|string|max:50',
            'email'   => 'nullable|email|max:255',
            'adresse' => 'nullable|string|max:255',
            'type'    => 'required|in:particulier,professionnel,etablissement',
            'notes'   => 'nullable|string',
        ]);

        $client->update($validated);

        return redirect()->route('admin.clients.show', $client)
                         ->with('success', 'Client mis à jour avec succès.');
    }

    public function destroy(Client $client)
    {
        if ($client->ventes()->count() > 0 || $client->demandes()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer ce client car des ventes ou demandes y sont liées.');
        }

        $client->delete();

        return redirect()->route('admin.clients.index')
                         ->with('success', 'Client supprimé avec succès.');
    }
}
