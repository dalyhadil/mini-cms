<?php

use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

function authorizationPostData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Article de test',
        'slug' => 'article-de-test',
        'excerpt' => 'Un extrait court.',
        'body' => 'Contenu assez long pour passer la validation.',
        'is_published' => '0',
    ], $overrides);
}

it('redirects guests to login when creating a post', function () {
    $this->post(route('posts.store'), authorizationPostData())
        ->assertRedirect(route('login'));
});

it('stores the logged-in user as the post author', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('posts.store'), authorizationPostData())
        ->assertRedirect();

    $this->assertDatabaseHas('posts', [
        'slug' => 'article-de-test',
        'user_id' => $user->id,
    ]);
});

it('allows an author to edit their own post', function () {
    $user = User::factory()->create();
    $post = Post::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('posts.edit', $post))
        ->assertOk();
});

it('forbids an author from editing another author post', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('posts.edit', $post))
        ->assertForbidden();
});

it('forbids an author from updating another author post', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('posts.update', $post), authorizationPostData())
        ->assertForbidden();
});

it('forbids an author from deleting another author post', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->delete(route('posts.destroy', $post))
        ->assertForbidden();
});

it('allows an administrator to update any post', function () {
    $post = Post::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('posts.update', $post), authorizationPostData([
            'title' => 'Article modifié par admin',
            'slug' => $post->slug,
        ]))
        ->assertRedirect(route('posts.show', $post));

    $this->assertDatabaseHas('posts', [
        'id' => $post->id,
        'title' => 'Article modifié par admin',
    ]);
});

it('forbids authors from managing categories but allows administrators', function () {
    $author = User::factory()->create();

    $this->actingAs($author)
        ->get(route('admin.categories.index'))
        ->assertForbidden();

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.categories.index'))
        ->assertOk();
});