<?php

namespace App\Livewire\Concerns;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;

trait HasBlogSidebar
{
    /**
     * @return Collection<int, Category>
     */
    #[Computed]
    public function categories(): Collection
    {
        return Category::query()
            ->whereHas('posts', fn (Builder $query): Builder => $query->published())
            ->withCount([
                'posts' => fn (Builder $query) => $query->published(),
            ])
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return Collection<int, Post>
     */
    #[Computed]
    public function popularPosts(): Collection
    {
        return Post::query()
            ->published()
            ->with(['user', 'category'])
            ->latest('published_at')
            ->limit(3)
            ->get();
    }

    /**
     * @return Collection<int, Post>
     */
    #[Computed]
    public function suggestions(): Collection
    {
        return Post::query()
            ->published()
            ->latest('published_at')
            ->limit(4)
            ->get(['id', 'title', 'slug']);
    }
}
