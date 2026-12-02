<x-layout>
    <x-slot:title>{{ $post['title'] }} - Mini-CMS</x-slot:title>

    <article>
        <h1 class="text-3xl font-bold">{{ $post['title'] }}</h1>

        <div class="mt-4">
            <x-alert type="info">
                Publié en {{ $post['year'] }}
            </x-alert>
        </div>

        <p class="mt-6 leading-relaxed text-gray-700">{{ $post['body'] }}</p>
    </article>

    <p class="mt-8">
        <a href="{{ route('posts.index') }}" class="text-red-600 underline">
            Retour à la liste des articles
        </a>
    </p>
</x-layout>