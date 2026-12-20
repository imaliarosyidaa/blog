<?php

use App\Livewire\Home;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

it('renders article category, reading time, and SEO metadata', function () {
    $category = Category::factory()->create([
        'name' => 'Data Science',
        'slug' => 'data-science',
    ]);

    $post = Post::factory()->published()->for($category)->create([
        'title' => 'Membaca Data untuk Keputusan Harian',
        'slug' => 'membaca-data-untuk-keputusan-harian',
        'excerpt' => 'Ringkasan singkat tentang membaca data.',
        'content' => str_repeat('<p>Kata kata kata kata.</p>', 200),
        'meta_title' => 'Judul Meta Khusus',
        'meta_description' => 'Deskripsi meta khusus untuk pengujian.',
        'thumbnail' => 'articles/data-science.jpg',
    ]);

    $this->get(route('articles.show', $post))
        ->assertOk()
        ->assertSee('Data Science')
        ->assertSee('Judul Meta Khusus')
        ->assertSee('Deskripsi meta khusus untuk pengujian.')
        ->assertSee('/storage/articles/data-science.jpg', false)
        ->assertSee('menit baca')
        ->assertSee('og:image', false);

    expect($post->fresh()->reading_time)->toBeGreaterThan(1);
});

it('calculates reading time from the actual word count', function () {
    $post = Post::factory()->create([
        'content' => trim(str_repeat('kata ', 400)),
    ]);

    expect($post->fresh()->reading_time)->toBe(2);
});

it('filters the article listing by category', function () {
    $dataCategory = Category::factory()->create([
        'name' => 'Data Science',
        'slug' => 'data-science',
    ]);

    $webCategory = Category::factory()->create([
        'name' => 'Web Development',
        'slug' => 'web-development',
    ]);

    $dataPost = Post::factory()->published()->for($dataCategory)->create([
        'title' => 'Artikel Data Science',
    ]);

    Post::factory()->published()->for($webCategory)->create([
        'title' => 'Artikel Web Development',
    ]);

    $this->get(route('categories.show', $dataCategory))->assertOk();

    $component = Livewire::test(Home::class, ['category' => $dataCategory]);

    expect(collect($component->instance()->posts->items())->pluck('id')->all())
        ->toBe([$dataPost->getKey()]);
});

it('exposes a thumbnail url from the public disk', function () {
    Storage::disk('public')->put('articles/example.jpg', 'fake-image');

    $post = Post::factory()->create([
        'thumbnail' => 'articles/example.jpg',
    ]);

    expect($post->thumbnail_url)->toEndWith('/storage/articles/example.jpg');

    Storage::disk('public')->delete('articles/example.jpg');
});
