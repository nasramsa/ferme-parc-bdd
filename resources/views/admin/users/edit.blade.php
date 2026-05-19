@extends('layouts.admin')
@section('title', 'Modifier utilisateur')

@section('content')

<div class="mb-6">
    <a href="{{ route('admin.users.show', $user) }}"
       class="text-gray-500 text-sm hover:underline">← Retour</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Modifier — {{ $user->name }}</h1>
</div>

<form method="POST" action="{{ route('admin.users.update', $user) }}"
      enctype="multipart/form-data"
      class="bg-white rounded-xl shadow p-6 max-w-xl">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        {{-- Photo actuelle + nouvelle --}}
        <div class="md:col-span-2 flex items-center gap-6">
            <div class="w-20 h-20 rounded-full overflow-hidden bg-green-100
                        flex items-center justify-center text-4xl" id="preview-container">
                @if($user->photo)
                    <img id="preview-img"
                         src="{{ Storage::url($user->photo) }}"
                         alt="" class="w-full h-full object-cover">
                    <span id="preview-placeholder" class="hidden">👤</span>
                @else
                    <span id="preview-placeholder">👤</span>
                    <img id="preview-img" src="" alt="" class="hidden w-full h-full object-cover">
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Changer la photo
                </label>
                <input type="file" name="photo" id="photo-input" accept="image/*"
                       class="text-sm text-gray-500">
            </div>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet *</label>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}" required
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Nouveau mot de passe
                <span class="text-gray-400 font-normal">(vide = inchangé)</span>
            </label>
            <input type="password" name="password"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmer</label>
            <input type="password" name="password_confirmation"
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Rôle *</label>
            <select name="role" required
                    class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-green-500">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                            {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>

    <div class="mt-6 flex gap-3">
        <button type="submit"
                class="bg-green-700 text-white px-6 py-2 rounded-lg hover:bg-green-800 text-sm">
            Enregistrer
        </button>
        <a href="{{ route('admin.users.show', $user) }}"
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