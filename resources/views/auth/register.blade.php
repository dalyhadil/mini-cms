<x-layout>
    <x-slot:title>Inscription - Mini-CMS</x-slot:title>

    <x-page-header title="Créer un compte" subtitle="Un compte auteur permet d'écrire et de modifier ses propres articles." />

    <form method="POST" action="{{ route('register.store') }}" class="max-w-md space-y-5">
        @csrf

        <div>
            <label for="name">Nom</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border px-3 py-2">
            @error('name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border px-3 py-2">
            @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password">Mot de passe (8 caractères au moins)</label>
            <input type="password" id="password" name="password" class="mt-1 w-full rounded-md border px-3 py-2">
            @error('password') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="mt-1 w-full rounded-md border px-3 py-2">
        </div>

        <button type="submit" class="rounded-md bg-indigo-600 px-5 py-2.5 text-white">Créer mon compte</button>
    </form>
</x-layout>