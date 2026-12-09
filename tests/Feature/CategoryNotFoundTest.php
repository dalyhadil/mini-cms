<?php

use App\Models\Category;

beforeEach(function () {
    $this->withoutVite();
});

it('shows available categories when a category slug is unknown', function () {
    $category = Category::factory()->create([
        'name' => 'Laravel',
        'slug' => 'laravel',
    ]);

    $this->get('/posts/categorie/inconnue')
        ->assertNotFound()
        ->assertSee('Catégorie introuvable')
        ->assertSee('Laravel')
        ->assertSee(route('posts.category', $category), false);
});