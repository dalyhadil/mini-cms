<x-layout>
    <x-slot:title>Gestion des tags - Mini-CMS</x-slot:title>

    <x-page-header title="Gestion des tags" subtitle="Créer et gérer les tags." />

    @if (session('success'))
        <x-alert type="success" title="Succès" class="mb-6">
            {{ session('success') }}
        </x-alert>
    @endif

    <a href="{{ route('admin.tags.create') }}" class="inline-block mb-6 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
        Nouveau tag
    </a>

    <div class="max-w-3xl space-y-3">
        @forelse ($tags as $tag)
            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-white p-4">
                <div>
                    <h2 class="font-semibold text-gray-900">{{ $tag->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $tag->slug }} · {{ $tag->posts_count }} article(s)</p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.tags.edit', $tag) }}" class="text-sm text-indigo-600 hover:underline">Modifier</a>

                    <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Supprimer ce tag ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <x-alert type="warning" title="Aucun tag">
                Aucun tag disponible.
            </x-alert>
        @endforelse
    </div>
</x-layout>