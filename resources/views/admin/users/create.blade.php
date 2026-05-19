@extends('layouts.admin')
@section('title', 'Créer un utilisateur')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.users.index') }}"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Créer un utilisateur</h1>
</div>

<form method="POST" action="{{ route('admin.users.store') }}"
      enctype="multipart/form-data"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="md:col-span-2 flex flex-col items-center gap-3">
            <div class="w-24 h-24 rounded-full bg-green-100 flex items-center justify-center
                        text-4xl overflow-hidden" id="preview-container">
                <span id="preview-placeholder">👤</span>
                <img id="preview-img" src="" alt="" class="hidden w-full h-full object-cover">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1 text-center">
                    Photo de profil
                </label>
                <input type="file" name="photo" id="photo-input"
                       accept="image/*"
                       class="text-sm text-gray-500">
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe *</label>
            <input type="password" name="password" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer *</label>
            <input type="password" name="password_confirmation" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Rôle *</label>
            <select name="role" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                <option value="">Sélectionner un rôle...</option>
                @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                            {{ old('role') == $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Créer l'utilisateur
        </button>
        <a href="{{ route('admin.users.index') }}"
           class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg text-sm">
            Annuler
        </a>
    </div>
</form>

<script>
document.getElementById('photo-input').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-placeholder').classList.add('hidden');
            const img = document.getElementById('preview-img');
            img.src = e.target.result;
            img.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
});
</script>

@endsection