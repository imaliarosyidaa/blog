<?php

use App\Livewire\Home;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Livewire\Livewire;

it('only shows published posts on the home page', function () {
    $user = User::factory()->create();

    $publishedPost = Post::factory()->for($user)->published()->create([
        'title' => 'Published Article Alpha',
    ]);

    $draftPost = Post::factory()->for($user)->draft()->create([
        'title' => 'Draft Article Beta',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee($publishedPost->title)
        ->assertDontSee($draftPost->title);
});

it('filters posts by tag', function () {
    $user = User::factory()->create();
    $laravel = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $php = Tag::factory()->create(['name' => 'PHP', 'slug' => 'php']);

    $laravelPost = Post::factory()->for($user)->published()->create([
        'title' => 'Laravel Queue Tutorial',
    ]);
    $laravelPost->tags()->attach($laravel);

    $phpPost = Post::factory()->for($user)->published()->create([
        'title' => 'PHP Array Tutorial',
    ]);
    $phpPost->tags()->attach($php);

    $this->get(route('tags.show', $laravel))->assertOk();

    $component = Livewire::test(Home::class, ['tag' => $laravel]);

    expect(collect($component->instance()->posts->items())->pluck('id')->all())
        ->toBe([$laravelPost->getKey()]);
});

it('searches published posts', function () {
    $user = User::factory()->create();

    $deployPost = Post::factory()->for($user)->published()->create([
        'title' => 'Deploying Laravel To Production',
        'content' => 'A deployment walkthrough.',
    ]);

    Post::factory()->for($user)->published()->create([
        'title' => 'JavaScript Closures Explained',
        'content' => 'A JavaScript deep dive.',
    ]);

    $this->get(route('home', ['q' => 'Deploying']))->assertOk();

    $component = Livewire::test(Home::class)->set('search', 'Deploying');

    expect(collect($component->instance()->posts->items())->pluck('id')->all())
        ->toBe([$deployPost->getKey()]);
});

it('shows a published article', function () {
    $post = Post::factory()->published()->create([
        'title' => 'Published Article Detail',
        'content' => 'The full article body.',
    ]);

    $post->tags()->attach(Tag::factory()->create());

    $this->get(route('articles.show', $post))
        ->assertOk()
        ->assertSee($post->title)
        ->assertSee('The full article body.');
});

it('returns a 404 for a draft article', function () {
    $post = Post::factory()->draft()->create();

    $this->get(route('articles.show', $post))->assertNotFound();
});

it('returns a 404 for a scheduled article', function () {
    $post = Post::factory()->published()->create([
        'published_at' => now()->addDay(),
    ]);

    $this->get(route('articles.show', $post))->assertNotFound();
});

it('shows a published page', function () {
    $page = Page::factory()->published()->create([
        'title' => 'About Kitab Coding',
    ]);

    $this->get(route('pages.show', $page))
        ->assertOk()
        ->assertSee($page->title);
});

it('returns a 404 for a draft page', function () {
    $page = Page::factory()->create();

    $this->get(route('pages.show', $page))->assertNotFound();
});
