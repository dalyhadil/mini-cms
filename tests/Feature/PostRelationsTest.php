<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
    $this->actingAs(User::factory()->admin()->create());
});

it('lists posts with their category, author and tags without lazy loading', function () {
    $category = Category::factory()->create(['name' => 'Tutoriels']);
    $tag = Tag::factory()->create(['name' => 'Astuce']);
    $author = User::factory()->create(['name' => 'Amira Ben Salah']);

    $posts = Post::factory(3)->published()->create([
        'category_id' => $category->id,
        'user_id' => $author->id,
    ]);

    $posts->each(fn (Post $post) => $post->tags()->attach($tag));

    $this->get(route('posts.index'))
        ->assertOk()
        ->assertSee('Tutoriels')
        ->assertSee('Amira Ben Salah')
        ->assertSee('Astuce');
});

it('keeps the posts when their category is deleted', function () {
    $category = Category::factory()->create();
    $post = Post::factory()->create(['category_id' => $category->id]);

    $category->delete();

    $this->assertDatabaseHas('posts', ['id' => $post->id]);
    expect($post->fresh()->category_id)->toBeNull();
});

it('replaces the tags of a post with sync', function () {
    $post = Post::factory()->create();
    $tags = Tag::factory(3)->create();

    $post->tags()->attach([$tags[0]->id, $tags[1]->id]);
    $post->tags()->sync([$tags[1]->id, $tags[2]->id]);

    expect($post->tags()->count())->toBe(2);
    $this->assertDatabaseMissing('post_tag', ['post_id' => $post->id, 'tag_id' => $tags[0]->id]);
    $this->assertDatabaseHas('post_tag', ['post_id' => $post->id, 'tag_id' => $tags[2]->id]);
});

it('removes the pivot rows when a post is deleted', function () {
    $post = Post::factory()->create();
    $tag = Tag::factory()->create();
    $post->tags()->attach($tag);

    $this->delete(route('posts.destroy', $post));

    $this->assertDatabaseMissing('post_tag', ['post_id' => $post->id]);
    $this->assertDatabaseHas('tags', ['id' => $tag->id]);
});

it('shows up to three other published posts from the same category', function () {
    $category = Category::factory()->create();

    $current = Post::factory()->published()->create([
        'title' => 'Current Post',
        'category_id' => $category->id,
        'published_at' => now()->subDays(10),
    ]);

    Post::factory()->published()->createMany([
        [
            'title' => 'Related One',
            'category_id' => $category->id,
            'published_at' => now()->subDays(1),
        ],
        [
            'title' => 'Related Two',
            'category_id' => $category->id,
            'published_at' => now()->subDays(2),
        ],
        [
            'title' => 'Related Three',
            'category_id' => $category->id,
            'published_at' => now()->subDays(3),
        ],
        [
            'title' => 'Related Four',
            'category_id' => $category->id,
            'published_at' => now()->subDays(4),
        ],
    ]);

    $draft = Post::factory()->create([
        'title' => 'Hidden Draft',
        'category_id' => $category->id,
    ]);

    $response = $this->get(route('posts.show', $current));

    $response->assertOk()
        ->assertSee('Dans la même catégorie')
        ->assertSee('Related One')
        ->assertSee('Related Two')
        ->assertSee('Related Three')
        ->assertDontSee('Related Four')
        ->assertDontSee('Hidden Draft');

    $response->assertViewHas('related', function ($related) use ($current, $draft) {
        expect($related)->toHaveCount(3);
        expect($related->pluck('id'))->not->toContain($current->id);
        expect($related->pluck('id'))->not->toContain($draft->id);

        return true;
    });
});
