<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    // Back-office — liste
    public function index()
    {
        $faqs = Faq::orderBy('categorie')->orderBy('ordre')->get();
        return view('admin.faqs.index', compact('faqs'));
    }

    public function create()
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question'  => 'required|string|max:300',
            'reponse'   => 'required|string',
            'categorie' => 'required|string|max:100',
            'ordre'     => 'required|integer|min:0',
            'active'    => 'nullable|boolean',
        ]);

        $validated['active'] = $request->has('active');
        Faq::create($validated);

        return redirect()->route('admin.faqs.index')
                         ->with('success', 'FAQ ajoutée.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question'  => 'required|string|max:300',
            'reponse'   => 'required|string',
            'categorie' => 'required|string|max:100',
            'ordre'     => 'required|integer|min:0',
        ]);

        $validated['active'] = $request->has('active');
        $faq->update($validated);

        return redirect()->route('admin.faqs.index')
                         ->with('success', 'FAQ mise à jour.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();
        return redirect()->route('admin.faqs.index')
                         ->with('success', 'FAQ supprimée.');
    }
}