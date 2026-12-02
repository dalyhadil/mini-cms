<x-layout>
    <x-slot:title>{{ $heading }} - Mini-CMS</x-slot:title>

    <h1 class="text-3xl font-bold">{{ $heading }}</h1>

    <ul class="mt-6 space-y-4">
        @foreach ($posts as $slug => $post)
            <x-post-card :post="$post" :slug="$slug" />
        @endforeach
    </ul>
</x-layout>