@extends('layouts.admin')
@section('title', 'FAQ')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">❓ FAQ</h1>
    <a href="{{ route('admin.faqs.create') }}"
       class="bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-medium
              hover:bg-green-800 transition">
        + Ajouter une question
    </a>
</div>

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-green-800 text-white text-xs uppercase tracking-wide">
            <tr>
                <th class="px-4 py-3 text-left">Question</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-left">Ordre</th>
                <th class="px-4 py-3 text-left">Statut</th>
                <th class="px-4 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($faqs as $faq)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium max-w-sm">
                    {{ \Illuminate\Support\Str::limit($faq->question, 60) }}
                </td>
                <td class="px-4 py-3">{{ $faq->categorie }}</td>
                <td class="px-4 py-3">{{ $faq->ordre }}</td>
                <td class="px-4 py-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $faq->active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $faq->active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-1.5">
                        <a href="{{ route('admin.faqs.edit', $faq) }}"
                           class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700
                                  rounded-lg text-xs font-medium hover:bg-amber-100 transition">
                            Modifier
                        </a>
                        <form method="POST"
                              action="{{ route('admin.faqs.destroy', $faq) }}"
                              onsubmit="return confirm('Supprimer ?')"
                              class="inline">
                            @csrf @method('DELETE')
                            <button class="inline-flex items-center px-2.5 py-1.5 bg-red-50 text-red-700
                                           rounded-lg text-xs font-medium hover:bg-red-100 transition">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-12 text-center text-gray-400">
                    Aucune FAQ. Commencez par en ajouter une.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection