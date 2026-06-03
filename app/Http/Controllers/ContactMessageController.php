<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Affiche la liste des messages de contact
     */
    public function index(Request $request)
    {
        $query = ContactMessage::query();

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $messages = $query->latest()->paginate(15);

        return view('admin.contact.index', compact('messages'));
    }

    /**
     * Affiche le détail d'un message
     */
    public function show(ContactMessage $message)
    {
        $message->markAsRead();
        return view('admin.contact.show', compact('message'));
    }

    /**
     * Marque le message comme traité
     */
    public function markProcessed(ContactMessage $message)
    {
        $message->markAsProcessed();
        return back()->with('success', 'Message marqué comme traité.');
    }

    /**
     * Supprime un message
     */
    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.contact.index')
                         ->with('success', 'Message supprimé.');
    }
}
