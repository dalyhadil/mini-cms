<x-layout>
    <x-slot:title>Gestion des catégories - Mini-CMS</x-slot:title>

    <x-page-header title="Gestion des catégories" subtitle="Créer et gérer les catégories." />

    @if (session('success'))
        <x-alert type="success" title="Succès" class="mb-6">
            {{ session('success') }}
        </x-alert>
    @endif

    <a href="{{ route('admin.categories.create') }}" class="inline-block mb-6 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
        Nouvelle catégorie
    </a>

    <div class="max-w-3xl space-y-3">
        @forelse ($categories as $category)
            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-4">
                <div>
                    <h2 class="font-semibold text-gray-900">{{ $category->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $category->slug }} · {{ $category->posts_count }} article(s)</p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-sm text-indigo-600 hover:underline">Modifier</a>

                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Supprimer cette catégorie ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <x-alert type="warning" title="Aucune catégorie">
                Aucune catégorie disponible.
            </x-alert>
        @endforelse
    </div>
</x-layout>