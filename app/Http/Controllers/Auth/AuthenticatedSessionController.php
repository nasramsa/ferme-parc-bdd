<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\ActivityLog;

class AuthenticatedSessionController extends Controller
{
    /**
     * Affiche la page de connexion / admin/login
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Traite la connexion
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        ActivityLog::log('login', "Connexion réussie");

        // redirige toujours vers le dashboard
        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Deconnexion
     */
    public function destroy(Request $request): RedirectResponse
    {
        ActivityLog::log('logout', "Déconnexion");

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // redirige vers vers /login
        return redirect('/admin/login');
    }
}
