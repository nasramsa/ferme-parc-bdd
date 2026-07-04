<?php

namespace App\Http\Controllers;

use App\Models\Employe;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ActivityLog;

class EmployeController extends Controller
{
    public function index()
    {
        $employes = Employe::with('user')->paginate(15);
        return view('admin.employes.index', compact('employes'));
    }

    public function create()
    {
        // Propose les utilisateurs superviseurs non encore liés à un employé
        $users = User::role('superviseur')
                     ->whereDoesntHave('employe')
                     ->get();
        return view('admin.employes.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'     => 'required|string|max:100',
            'prenom'  => 'nullable|string|max:100',
            'role'    => 'required|string|max:100',
            'contact' => 'nullable|string|max:50',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $employe = Employe::create($validated);

        ActivityLog::log('created', "Employé ajouté : {$employe->nom} {$employe->prenom}", 'Employe', $employe->id);

        return redirect()->route('admin.employes.index')
                         ->with('success', 'Employé ajouté.');
    }

    public function show(Employe $employe)
    {
        $employe->load('user');
        return view('admin.employes.show', compact('employe'));
    }

    public function edit(Employe $employe)
    {
        $users = User::role('superviseur')->get();
        return view('admin.employes.edit', compact('employe', 'users'));
    }

    public function update(Request $request, Employe $employe)
    {
        $validated = $request->validate([
            'nom'     => 'required|string|max:100',
            'prenom'  => 'nullable|string|max:100',
            'role'    => 'required|string|max:100',
            'contact' => 'nullable|string|max:50',
            'user_id' => 'nullable|exists:users,id',
        ]);

        $employe->update($validated);

        ActivityLog::log('updated', "Employé modifié : {$employe->nom} {$employe->prenom}", 'Employe', $employe->id);

        return redirect()->route('admin.employes.show', $employe)
                         ->with('success', 'Employé mis à jour.');
    }

    public function destroy(Employe $employe)
    {
        $employeId = $employe->id;
        $employeNom = "{$employe->nom} {$employe->prenom}";
        $employe->delete();

        ActivityLog::log('deleted', "Employé supprimé : {$employeNom}", 'Employe', $employeId);

        return redirect()->route('admin.employes.index')
                         ->with('success', 'Employé supprimé.');
    }
}