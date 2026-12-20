<?php

namespace App\Livewire;

use App\Models\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PageShow extends Component
{
    public Page $page;

    public function mount(Page $page): void
    {
        abort_unless($page->isPublished(), 404);

        $this->page = $page;
    }

    /**
     * @return Collection<int, Page>
     */
    #[Computed]
    public function otherPages(): Collection
    {
        return Page::query()
            ->published()
            ->whereKeyNot($this->page->getKey())
            ->orderBy('title')
            ->get(['id', 'title', 'slug']);
    }

    public function render(): View
    {
        return view('livewire.page-show')->layoutData([
            'title' => $this->page->title,
            'metaDescription' => $this->page->excerpt,
            'ogType' => 'website',
            'canonical' => route('pages.show', $this->page),
        ]);
    }
}
