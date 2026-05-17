@extends('layouts.admin')
@section('title', 'Fiche animal')

@section('content')

<div class="mb-6 flex justify-between items-start">
    <div>
        <a href="{{ route('admin.animaux.index') }}" class="text-gray-500 text-sm hover:underline">← Retour</a>
        <h1 class="text-2xl font-bold text-gray-800 mt-2">
            {{ $animal->nom ?? $animal->espece->nom }}
        </h1>
        <p class="text-gray-500 text-sm">{{ $animal->espece->nom }} · {{ $animal->race->nom ?? 'Race non précisée' }}</p>
    </div>
    <div class="flex gap-2 flex-wrap justify-end">
        <a href="{{ route('admin.animaux.pdf', $animal) }}"
           class="bg-gray-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-800">
            📄 Exporter PDF
        </a>
        @role('admin|superviseur')
        <a href="{{ route('admin.animaux.edit', $animal) }}"
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm hover:bg-yellow-600">
            ✏️ Modifier
        </a>
        @endrole
        @role('admin')
        <form method="POST" action="{{ route('admin.animaux.destroy', $animal) }}"
              onsubmit="return confirm('Supprimer cet animal ?')">
            @csrf @method('DELETE')
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">
                🗑️ Supprimer
            </button>
        </form>
        @endrole
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Infos principales --}}
    <div class="lg:col-span-2 space-y-6">

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Informations générales</h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div><dt class="text-gray-500">Catégorie</dt><dd class="font-medium">{{ $animal->categorie->nom }}</dd></div>
                <div><dt class="text-gray-500">Espèce</dt><dd class="font-medium">{{ $animal->espece->nom }}</dd></div>
                <div><dt class="text-gray-500">Race</dt><dd class="font-medium">{{ $animal->race->nom ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">Sexe</dt><dd class="font-medium">{{ ucfirst($animal->sexe) }}</dd></div>
                <div><dt class="text-gray-500">Date d'entrée</dt><dd class="font-medium">{{ $animal->date_entree->format('d/m/Y') }}</dd></div>
                <div><dt class="text-gray-500">Pays d'origine</dt><dd class="font-medium">{{ $animal->pays_origine ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">Statut</dt>
                    <dd>
                        <span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">
                            {{ ucfirst(str_replace('_', ' ', $animal->statut)) }}
                        </span>
                    </dd>
                </div>
                <div><dt class="text-gray-500">Vitrine</dt><dd>{{ $animal->disponible_vitrine ? '✅ Visible' : '❌ Masqué' }}</dd></div>
            </dl>
        </div>

        {{-- Historique soins --}}
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-semibold text-gray-800">🩺 Soins</h2>
                @role('admin|veterinaire')
                <a href="{{ route('admin.soins.create', ['animal_id' => $animal->id]) }}"
                   class="bg-green-700 text-white px-3 py-1 rounded text-xs hover:bg-green-800">
                    + Ajouter
                </a>
                @endrole
            </div>
            @forelse($animal->soins as $soin)
            <div class="border-b last:border-0 py-3 text-sm">
                <div class="flex justify-between">
                    <span class="font-medium">{{ ucfirst(str_replace('_', ' ', $soin->type_intervention)) }}</span>
                    <span class="text-gray-400">{{ $soin->date->format('d/m/Y') }}</span>
                </div>
                <p class="text-gray-500 mt-1">{{ $soin->observations ?? '—' }}</p>
                <p class="text-xs text-gray-400 mt-1">Par {{ $soin->user->name }}</p>
            </div>
            @empty
            <p class="text-gray-400 text-sm">Aucun soin enregistré.</p>
            @endforelse
        </div>

    </div>

    {{-- Actions statut + vitrine --}}
    <div class="space-y-6">

        @role('admin|superviseur')
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-4">Changer le statut</h2>
            <form method="POST" action="{{ route('admin.animaux.statut', $animal) }}">
                @csrf @method('PATCH')
                <select name="statut"
                        class="w-full border rounded-lg px-3 py-2 text-sm mb-3 focus:ring-2 focus:ring-green-500">
                    @foreach(['disponible','vendu','en_soin','decede','sur_commande'] as $s)
                        <option value="{{ $s }}" {{ $animal->statut == $s ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $s)) }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                        class="w-full bg-green-700 text-white py-2 rounded-lg text-sm hover:bg-green-800">
                    Mettre à jour
                </button>
            </form>
        </div>
        @endrole

        @role('admin')
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-base font-semibold text-gray-800 mb-3">Vitrine publique</h2>
            <p class="text-sm text-gray-500 mb-3">
                {{ $animal->disponible_vitrine ? 'Visible sur la vitrine.' : 'Non visible sur la vitrine.' }}
            </p>
            <form method="POST" action="{{ route('admin.animaux.vitrine', $animal) }}">
                @csrf @method('PATCH')
                <button type="submit"
                        class="w-full {{ $animal->disponible_vitrine ? 'bg-red-500 hover:bg-red-600' : 'bg-blue-600 hover:bg-blue-700' }}
                               text-white py-2 rounded-lg text-sm">
                    {{ $animal->disponible_vitrine ? '🙈 Retirer de la vitrine' : '👁️ Publier sur la vitrine' }}
                </button>
            </form>
        </div>
        @endrole

    </div>

</div>

{{-- Galerie médias --}}
<div class="bg-white rounded-xl shadow p-6 mt-6">
    <h2 class="text-base font-semibold text-gray-800 mb-4">📸 Galerie</h2>

    @if($animal->medias->count() > 0)
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
        @foreach($animal->medias->where('type', 'photo') as $photo)
        <div class="relative group">
            <img src="{{ $photo->getUrl() }}" alt="{{ $photo->titre ?? '' }}"
                 class="w-full h-32 object-cover rounded-lg">
            @if($photo->est_principale)
                <span class="absolute top-1 left-1 bg-green-600 text-white text-xs px-2 py-0.5 rounded">
                    Principale
                </span>
            @endif
            @role('admin')
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100
                        transition rounded-lg flex items-center justify-center gap-1">
                @if(!$photo->est_principale)
                <form method="POST" action="{{ route('admin.medias.principale', $photo) }}">
                    @csrf @method('PATCH')
                    <button class="bg-green-600 text-white text-xs px-2 py-1 rounded">⭐</button>
                </form>
                @endif
                <form method="POST" action="{{ route('admin.medias.destroy', $photo) }}"
                      onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button class="bg-red-600 text-white text-xs px-2 py-1 rounded">🗑️</button>
                </form>
            </div>
            @endrole
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-400 text-sm mb-4">Aucune photo.</p>
    @endif

    @role('admin')
    <form method="POST" action="{{ route('admin.animaux.medias.store', $animal) }}"
          enctype="multipart/form-data" class="border-t pt-4 flex gap-3 items-end flex-wrap">
        @csrf
        <div>
            <label class="text-xs text-gray-600 block mb-1">Type</label>
            <select name="type" id="media-type"
                    class="border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="photo">Photo</option>
                <option value="video">Vidéo (URL)</option>
            </select>
        </div>
        <div id="champ-fichier">
            <label class="text-xs text-gray-600 block mb-1">Fichier</label>
            <input type="file" name="fichier" accept="image/*"
                   class="border rounded-lg px-3 py-2 text-sm">
        </div>
        <div id="champ-url" class="hidden">
            <label class="text-xs text-gray-600 block mb-1">URL</label>
            <input type="url" name="url" class="border rounded-lg px-3 py-2 text-sm w-56">
        </div>
        <button type="submit"
                class="bg-green-700 text-white px-4 py-2 rounded-lg text-sm hover:bg-green-800">
            Ajouter
        </button>
    </form>
    <script>
        document.getElementById('media-type').addEventListener('change', function () {
            document.getElementById('champ-fichier').classList.toggle('hidden', this.value === 'video');
            document.getElementById('champ-url').classList.toggle('hidden', this.value !== 'video');
        });
    </script>
    @endrole
</div>

@endsection