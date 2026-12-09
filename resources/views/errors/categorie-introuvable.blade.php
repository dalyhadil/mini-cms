<x-layout>
    <x-slot:title>Catégorie introuvable - Mini-CMS</x-slot:title>

    <x-page-header title="Catégorie introuvable" subtitle="Cette catégorie n'existe pas ou a été supprimée." />

    <x-alert type="info" title="Catégories disponibles" class="max-w-2xl">
        Choisissez une catégorie dans la liste.
    </x-alert>

    @if ($categories->isNotEmpty())
        <ul class="mt-6 space-y-2">
            @foreach ($categories as $category)
                <li>
                    <a href="{{ route('posts.category', $category) }}" class="font-medium text-indigo-600 hover:underline">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p class="mt-6 text-gray-600">Aucune catégorie disponible.</p>
    @endif

    <p class="mt-6">
        <a href="{{ route('home') }}" class="font-medium text-indigo-600 hover:underline">Retour à l'accueil</a>
    </p>
</x-layout>