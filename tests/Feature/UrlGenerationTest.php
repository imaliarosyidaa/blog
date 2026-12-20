<?php

use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;

it('generates slug urls for frontend routes', function () {
    $post = Post::factory()->published()->create(['slug' => 'my-post']);
    $tag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $page = Page::factory()->published()->create(['slug' => 'tentang']);

    expect(route('articles.show', $post))->toEndWith('/artikel/my-post');
    expect(route('tags.show', $tag))->toEndWith('/tag/laravel');
    expect(route('pages.show', $page))->toEndWith('/halaman/tentang');
    expect(route('filament.admin.resources.posts.edit', ['record' => $post]))
        ->toContain('/admin/posts/'.$post->getKey().'/edit');
});
