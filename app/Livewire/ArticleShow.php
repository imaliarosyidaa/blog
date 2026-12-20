<?php

namespace App\Livewire;

use App\Livewire\Concerns\HasBlogSidebar;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ArticleShow extends Component
{
    use HasBlogSidebar;

    public Post $post;

    public function mount(Post $post): void
    {
        abort_unless($post->isPublished(), 404);

        $this->post = $post->load(['user', 'category', 'tags']);
    }

    /**
     * @return Collection<int, Post>
     */
    #[Computed]
    public function relatedPosts(): Collection
    {
        $tagIds = $this->post->tags->modelKeys();
        $categoryId = $this->post->category_id;

        $query = Post::query()
            ->published()
            ->with(['user', 'category'])
            ->whereKeyNot($this->post->getKey());

        if ($categoryId !== null || $tagIds !== []) {
            $query->where(function (Builder $query) use ($categoryId, $tagIds): void {
                if ($categoryId !== null) {
                    $query->where('category_id', $categoryId);

                    if ($tagIds !== []) {
                        $query->orWhereHas(
                            'tags',
                            fn (Builder $query): Builder => $query->whereKey($tagIds),
                        );
                    }

                    return;
                }

                $query->whereHas(
                    'tags',
                    fn (Builder $query): Builder => $query->whereKey($tagIds),
                );
            });
        }

        $relatedPosts = $query
            ->latest('published_at')
            ->limit(4)
            ->get();

        if ($relatedPosts->isNotEmpty()) {
            return $relatedPosts;
        }

        return Post::query()
            ->published()
            ->with(['user', 'category'])
            ->whereKeyNot($this->post->getKey())
            ->latest('published_at')
            ->limit(4)
            ->get();
    }

    /**
     * @return Collection<int, Page>
     */
    #[Computed]
    public function latestPages(): Collection
    {
        return Page::query()
            ->published()
            ->latest('updated_at')
            ->limit(4)
            ->get();
    }

    public function render(): View
    {
        return view('livewire.article-show')->layoutData([
            'title' => $this->post->metaTitle(),
            'metaDescription' => $this->post->metaDescription(),
            'ogImage' => $this->post->thumbnail_url,
            'ogType' => 'article',
            'canonical' => route('articles.show', $this->post),
            'publishedTime' => $this->post->published_at?->toIso8601String(),
        ]);
    }
}
