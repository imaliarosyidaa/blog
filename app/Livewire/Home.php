<?php

namespace App\Livewire;

use App\Livewire\Concerns\HasBlogSidebar;
use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Home extends Component
{
    use HasBlogSidebar;
    use WithPagination;

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'category', except: '')]
    public ?string $selectedCategory = null;

    #[Url(as: 'tag', except: '')]
    public ?string $selectedTag = null;

    public function mount(?Category $category = null, ?Tag $tag = null): void
    {
        if ($category !== null) {
            $this->selectedCategory = $category->slug;
        }

        if ($tag !== null) {
            $this->selectedTag = $tag->slug;
        }
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function updatedSelectedTag(): void
    {
        $this->resetPage();
    }

    public function search(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset('search', 'selectedCategory', 'selectedTag');
        $this->resetPage();
    }

    #[Computed]
    public function activeCategory(): ?Category
    {
        if (blank($this->selectedCategory)) {
            return null;
        }

        return Category::query()
            ->where('slug', $this->selectedCategory)
            ->first();
    }

    #[Computed]
    public function activeTag(): ?Tag
    {
        if (blank($this->selectedTag)) {
            return null;
        }

        return Tag::query()
            ->where('slug', $this->selectedTag)
            ->first();
    }

    #[Computed]
    public function featuredPost(): ?Post
    {
        return Post::query()
            ->published()
            ->with(['user', 'category', 'tags'])
            ->latest('published_at')
            ->first();
    }

    /**
     * @return LengthAwarePaginator<int, Post>
     */
    #[Computed]
    public function posts(): LengthAwarePaginator
    {
        return Post::query()
            ->published()
            ->with(['user', 'category', 'tags'])
            ->when(
                filled($this->search),
                fn (Builder $query): Builder => $query->where(function (Builder $query): void {
                    $query
                        ->whereLike('title', "%{$this->search}%")
                        ->orWhereLike('excerpt', "%{$this->search}%")
                        ->orWhereLike('content', "%{$this->search}%");
                }),
            )
            ->when(
                filled($this->selectedCategory),
                fn (Builder $query): Builder => $query->whereHas(
                    'category',
                    fn (Builder $query): Builder => $query->where('slug', $this->selectedCategory),
                ),
            )
            ->when(
                filled($this->selectedTag),
                fn (Builder $query): Builder => $query->whereHas(
                    'tags',
                    fn (Builder $query): Builder => $query->where('slug', $this->selectedTag),
                ),
            )
            ->when(
                blank($this->search) && blank($this->selectedCategory) && blank($this->selectedTag),
                fn (Builder $query): Builder => $query->whereKeyNot($this->featuredPost?->getKey() ?? 0),
            )
            ->latest('published_at')
            ->paginate(6);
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
            ->limit(2)
            ->get();
    }

    public function render(): View
    {
        $activeCategory = $this->activeCategory;
        $activeTag = $this->activeTag;

        $title = match (true) {
            filled($this->search) => 'Hasil pencarian: '.$this->search,
            $activeCategory !== null => 'Kategori '.$activeCategory->name,
            $activeTag !== null => 'Artikel dengan tag '.$activeTag->name,
            default => null,
        };

        $metaDescription = filled($activeCategory?->description)
            ? $activeCategory->description
            : 'Tutorial pemrograman, artikel teknologi, dan panduan karier software engineer dari Kitab Coding.';

        return view('livewire.home')->layoutData([
            'title' => $title,
            'metaDescription' => $metaDescription,
            'ogImage' => $this->featuredPost?->thumbnail_url,
            'ogType' => 'website',
        ]);
    }
}
