<x-layout>
    <x-slot:title>Accueil - Mini-CMS</x-slot:title>

    <h1 class="text-3xl font-bold">Bienvenue sur Mini-CMS</h1>

    <div class="mt-4">
        <x-alert type="success">
            Bienvenue dans notre application Mini-CMS !
        </x-alert>
    </div>

    <p class="mt-4 text-gray-700">
        Mini-CMS est le projet fil rouge de l'Atelier Framework Côté Serveur (Laravel 13).
    </p>

    <h2 class="mt-8 mb-4 text-2xl font-bold">Parcourir par catégorie</h2>

    <ul class="mb-10 flex flex-wrap gap-3" aria-label="Catégories">
        @foreach ($categories as $category)
            <li>
                <a href="{{ route('posts.category', $category) }}"
                   class="inline-block rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-700 hover:border-indigo-600 hover:text-indigo-600">
                    {{ $category->name }} ({{ $category->posts_count }})
                </a>
            </li>
        @endforeach
    </ul>

@if ($tags->isNotEmpty())
    <h2 class="text-2xl font-bold mb-4">Tags populaires</h2>

    <ul class="mb-10 flex flex-wrap gap-3" aria-label="Tags populaires">
        @foreach ($tags as $tag)
            <li>
                <a href="{{ route('posts.tag', $tag) }}"
                   class="inline-block rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-700 hover:border-indigo-600 hover:text-indigo-600">
                    {{ $tag->name }} ({{ $tag->posts_count }})
                </a>
            </li>
        @endforeach
    </ul>
@endif


    <h2 class="mt-8 mb-4 text-2xl font-bold">Derniers articles publiés</h2>

    <div class="grid gap-6 md:grid-cols-2">
        @forelse ($latestPosts as $post)
            <x-post-card :post="$post" />
        @empty
            <x-alert type="warning" class="md:col-span-2">
                Aucun article publié pour le moment.
            </x-alert>
        @endforelse
    </div>

    <p class="mt-6">
        <a href="{{ route('about') }}" class="text-red-600 underline">
            En savoir plus sur le projet
        </a>
    </p>
</x-layout>
