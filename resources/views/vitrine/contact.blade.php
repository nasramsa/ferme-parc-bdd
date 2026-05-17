@extends('layouts.vitrine')
@section('title', 'Contact — Ferme Parc BDD')

@section('content')

<div class="bg-green-900 text-white py-12 px-8 text-center">
    <h1 class="text-4xl font-bold">Nous contacter</h1>
    <p class="text-green-200 mt-2">Pour toute demande d'achat, de visite ou de renseignement</p>
</div>

<div class="max-w-5xl mx-auto px-8 py-16">

    @if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-xl mb-8 text-sm">
        ✅ {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

        {{-- Infos de contact --}}
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-8">Nos coordonnées</h2>

            <div class="space-y-6">
                <div class="flex items-start gap-4">
                    <span class="text-2xl">📍</span>
                    <div>
                        <p class="font-semibold text-gray-800">Adresse</p>
                        <p class="text-gray-600 text-sm mt-1">Bayakh, Thiès, Sénégal</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="text-2xl">📞</span>
                    <div>
                        <p class="font-semibold text-gray-800">Téléphone</p>
                        <p class="text-gray-600 text-sm mt-1">+221 XX XXX XX XX</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="text-2xl">⏰</span>
                    <div>
                        <p class="font-semibold text-gray-800">Horaires</p>
                        <p class="text-gray-600 text-sm mt-1">Lundi – Vendredi : 8h00 – 17h00</p>
                        <p class="text-gray-600 text-sm">Samedi : 8h00 – 13h00</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <span class="text-2xl">🐾</span>
                    <div>
                        <p class="font-semibold text-gray-800">Visites</p>
                        <p class="text-gray-600 text-sm mt-1">
                            Les visites sont possibles sur rendez-vous.
                            Groupes scolaires, familles et professionnels bienvenus.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire --}}
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6">Envoyer un message</h2>

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('vitrine.contact.send') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                  focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sujet</label>
                    <select name="sujet"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                   focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="renseignement">Demande de renseignement</option>
                        <option value="achat">Achat d'animal</option>
                        <option value="visite">Demande de visite</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                    <textarea name="message" rows="5" required
                              class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm
                                     focus:ring-2 focus:ring-green-500 focus:border-green-500 outline-none
                                     resize-none">{{ old('message') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full bg-green-800 text-white py-3 rounded-xl font-semibold
                               hover:bg-green-900 transition">
                    Envoyer le message
                </button>

                <p class="text-xs text-gray-400 text-center">
                    Nous vous répondrons dans les 48 heures ouvrables.
                </p>
            </form>
        </div>

    </div>
</div>

@endsection