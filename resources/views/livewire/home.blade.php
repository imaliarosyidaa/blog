<div>
    <section class="bg-[#0875a6] text-white">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 lg:grid-cols-[1.15fr_1fr] lg:items-center">
            <div>
                <flux:heading size="2xl" level="1" class="max-w-xl text-white!">
                    {{ __('Menyediakan Tutorial Terlengkap di Kode mu') }}
                </flux:heading>

                <flux:text size="lg" class="mt-4 max-w-xl text-sky-100!">
                    {{ __('Yuk, pelajari bersama! Temukan framework dan bahasa pemrograman kesayanganmu. Semuanya ada di sini.') }}
                </flux:text>

                    <form wire:submit="search" class="mt-6 max-w-md space-y-2">
                        <div class="flex gap-2">
                            <flux:input wire:model.live.debounce.400ms="search" type="search" icon="magnifying-glass"
                                :placeholder="__('Masukan kata kunci...')" class="w-full" />


<flux:button
    type="submit"
    variant="filled"
    icon="magnifying-glass"
    class="!border-0 !bg-gradient-to-r !from-blue-600 !to-violet-600 !text-white hover:!from-blue-700 hover:!to-violet-700 shadow-md shadow-violet-500/20"
>
    {{ __('Cari') }}
</flux:button>

                        </div>

                        <flux:select wire:model.live="selectedCategory" aria-label="{{ __('Filter kategori') }}">
                            <flux:select.option value="">{{ __('Semua kategori') }}</flux:select.option>

                            @foreach ($this->categories as $category)
                                <flux:select.option value="{{ $category->slug }}">{{ $category->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </form>

                <div class="mt-3 flex items-center gap-3 text-xs text-sky-100">
                    <span wire:loading wire:target="search,selectedTag,clearFilters" class="inline-flex items-center gap-1">
                        <flux:icon name="arrow-path" class="size-3 animate-spin" />
                        {{ __('Searching...') }}
                    </span>

                    @if (filled($search) || filled($selectedTag))
                        <button type="button" wire:click="clearFilters" class="underline hover:text-white">
                            {{ __('Reset filters') }}
                        </button>
                    @endif
                </div>
            </div>

            <div class="hidden lg:block">
                <flux:text size="sm" class="mb-3 uppercase tracking-widest text-sky-100!">
                    {{ __('Topik populer') }}
                </flux:text>

                @if ($this->categories->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($this->categories->take(4) as $category)
                            <a href="{{ route('categories.show', $category) }}"
                                class="rounded-xl border border-white/15 bg-white/10 p-4 transition hover:bg-white/20">
                                <div class="text-sm font-semibold text-white">{{ $category->name }}</div>
                                <div class="mt-1 text-xs text-sky-100">
                                    {{ trans_choice(':count artikel|:count artikel', $category->posts_count) }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <flux:text class="text-sky-100!">
                        {{ __('Categories will appear here once you add them in the admin panel.') }}
                    </flux:text>
                @endif
            </div>
        </div>
    </section>

    <nav class="bg-zinc-900 text-white">
        <div class="mx-auto flex max-w-6xl gap-6 overflow-x-auto px-4 py-2 text-xs whitespace-nowrap">
            @if ($this->categories->isNotEmpty())
                @foreach ($this->categories->take(6) as $category)
                    <a href="{{ route('categories.show', $category) }}" class="text-zinc-300 hover:text-white">
                        {{ $category->name }}
                    </a>
                @endforeach
            @else
                <span class="text-zinc-400">{{ __('Latest topics from the admin panel will appear here.') }}</span>
            @endif
        </div>
    </nav>

    <div class="mx-auto max-w-6xl px-4 py-10">
        @if ($this->categories->isNotEmpty())
            <section class="mb-12 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($this->categories->take(5) as $category)
                    <a href="{{ route('categories.show', $category) }}" wire:key="category-tile-{{ $category->id }}"
                        class="group relative flex h-24 flex-col justify-end overflow-hidden rounded-xl bg-gradient-to-br from-sky-500 to-sky-700 p-4 transition hover:-translate-y-1 hover:shadow-lg">
                        <flux:icon name="tag" class="absolute top-3 right-3 size-5 text-white/40" />
                        <div class="text-sm font-semibold text-white">{{ $category->name }}</div>
                        <div class="text-xs text-sky-100">{{ $category->posts_count }} {{ __('articles') }}</div>
                    </a>
                @endforeach
            </section>
        @endif

        <div class="grid gap-12 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <div class="min-w-0">
                @if (filled($search) || filled($selectedTag) || filled($selectedCategory))
                    <div class="mb-6 flex flex-wrap items-center gap-3">
                        <flux:heading size="lg" level="2">
                            @if (filled($selectedTag))
                                #{{ $this->activeTag?->name ?? $selectedTag }}
                            @elseif ($this->activeCategory)
                                {{ $this->activeCategory->name }}
                            @else
                                {{ __('Search results') }}
                            @endif
                        </flux:heading>

                        @if (filled($search))
                            <flux:badge color="sky">{{ $search }}</flux:badge>
                        @endif

                        <flux:text size="sm">
                            {{ trans_choice(':count article found|:count articles found', $this->posts->total()) }}
                        </flux:text>
                    </div>
                @endif

                @if (! filled($search) && ! filled($selectedTag) && ! filled($selectedCategory) && $this->featuredPost)
                    @php($featured = $this->featuredPost)

                    <article class="mb-10">
                        <a href="{{ route('articles.show', $featured) }}"
                            class="group relative block overflow-hidden rounded-2xl bg-zinc-900">
                            @if ($featured->thumbnail_url)
                                <img src="{{ $featured->thumbnail_url }}" alt="{{ $featured->title }}"
                                    class="absolute inset-0 h-full w-full object-cover opacity-60 transition duration-500 group-hover:scale-105">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-br from-sky-600 via-sky-700 to-zinc-900"></div>
                            @endif

                            <div class="relative bg-gradient-to-t from-black/90 via-black/50 to-transparent p-6 pt-24">
                                <flux:badge size="sm" color="sky">{{ __('Featured') }}</flux:badge>

                                <flux:heading size="xl" level="2" class="mt-3 max-w-2xl text-white!">
                                    {{ $featured->title }}
                                </flux:heading>

                                <flux:text class="mt-2 line-clamp-2 max-w-2xl text-white/80!">
                                    {{ $featured->excerpt }}
                                </flux:text>

                                <div class="mt-4 flex flex-wrap items-center gap-2 text-xs text-white/70">
                                    @if ($featured->category)
                                        <flux:badge size="sm" variant="outline" color="sky">
                                            {{ $featured->category->name }}
                                        </flux:badge>
                                    @endif

                                    <span>{{ $featured->user?->name ?? __('Unknown author') }}</span>
                                    <span aria-hidden="true">•</span>
                                    <time datetime="{{ $featured->published_at?->toDateString() }}">
                                        {{ $featured->published_at?->locale('id')->translatedFormat('d M Y') }}
                                    </time>
                                    <span aria-hidden="true">•</span>
                                    <span>{{ trans_choice(':count menit baca|:count menit baca', $featured->reading_time) }}</span>

                                    @foreach ($featured->tags as $tag)
                                        <flux:badge size="sm" variant="outline" color="sky">{{ $tag->name }}</flux:badge>
                                    @endforeach
                                </div>
                            </div>
                        </a>
                    </article>
                @endif

                <section aria-labelledby="recent-posts-heading">
                    <div class="mb-5 flex items-center justify-between gap-4 border-b border-zinc-200 pb-3 dark:border-zinc-700">
                        <flux:heading id="recent-posts-heading" size="lg" level="2">
                            {{ __('Recent Post') }}
                        </flux:heading>

                        <flux:text size="sm">{{ trans_choice(':count article|:count articles', $this->posts->total()) }}</flux:text>
                    </div>

                    <div wire:loading.class="opacity-60"
                        wire:target="search,selectedCategory,selectedTag,clearFilters,gotoPage,previousPage,nextPage"
                        class="transition-opacity">
                        @forelse ($this->posts as $post)
                            <article wire:key="post-{{ $post->id }}"
                                class="flex items-start gap-4 border-b border-zinc-100 py-5 last:border-b-0 dark:border-zinc-800">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if ($post->category)
                                            <flux:badge size="sm" color="sky">{{ $post->category->name }}</flux:badge>
                                        @endif
                                    </div>

                                    <flux:link href="{{ route('articles.show', $post) }}" variant="subtle"
                                        class="mt-1 block">
                                        <flux:heading size="lg" level="3" class="line-clamp-2 hover:text-sky-700! dark:hover:text-sky-400!">
                                            {{ $post->title }}
                                        </flux:heading>
                                    </flux:link>

                                    <flux:text size="sm" class="mt-2 line-clamp-2">
                                        {{ $post->excerpt }}
                                    </flux:text>

                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                                        <span>{{ $post->user?->name ?? __('Unknown author') }}</span>
                                        <span aria-hidden="true">•</span>
                                        <time datetime="{{ $post->published_at?->toDateString() }}">
                                            {{ $post->published_at?->locale('id')->translatedFormat('d M Y') }}
                                        </time>
                                        <span aria-hidden="true">•</span>
                                        <span>{{ trans_choice(':count menit baca|:count menit baca', $post->reading_time) }}</span>

                                        @foreach ($post->tags as $tag)
                                            <flux:badge size="sm" color="zinc">{{ $tag->name }}</flux:badge>
                                        @endforeach
                                    </div>
                                </div>

                                <x-frontend.post-thumbnail :post="$post" class="h-20 w-24 sm:h-24 sm:w-36" />
                            </article>
                        @empty
                            @php($isFiltering = filled($search) || filled($selectedTag) || filled($selectedCategory))

                            <x-frontend.empty-state icon="document-magnifying-glass"
                                :title="$isFiltering ? __('No articles match your filters') : ($this->featuredPost ? __('No more articles yet') : __('No articles published yet'))"
                                :description="$isFiltering ? __('Try a different keyword or reset the filters.') : ($this->featuredPost ? __('New published posts will appear here automatically.') : __('Create a published post in the admin panel and it will appear here automatically.'))">
                                @if ($isFiltering)
                                    <flux:button wire:click="clearFilters" size="sm" variant="primary">
                                        {{ __('Reset filters') }}
                                    </flux:button>
                                @endif
                            </x-frontend.empty-state>
                        @endforelse
                    </div>

                    @if ($this->posts->hasPages())
                        <div class="mt-8">
                            <flux:pagination :paginator="$this->posts" />
                        </div>
                    @endif
                </section>

                @if ($this->latestPages->isNotEmpty())
                    <section class="mt-12" aria-labelledby="how-to-heading">
                        <flux:heading id="how-to-heading" size="lg" level="2" class="mb-5 border-b border-zinc-200 pb-3 dark:border-zinc-700">
                            {{ __('How To') }}
                        </flux:heading>

                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($this->latestPages as $page)
                                <a href="{{ route('pages.show', $page) }}" wire:key="page-card-{{ $page->id }}"
                                    class="rounded-xl border border-zinc-200 bg-white p-5 transition hover:border-sky-300 hover:shadow-sm dark:border-zinc-700 dark:bg-zinc-800">
                                    <div class="flex h-24 items-center justify-center rounded-lg bg-gradient-to-br from-sky-50 to-sky-100 dark:from-zinc-700 dark:to-zinc-800">
                                        <flux:icon name="document-text" class="size-8 text-sky-500 dark:text-sky-400" />
                                    </div>
                                    <flux:heading size="lg" level="3" class="mt-3">{{ $page->title }}</flux:heading>
                                    <flux:text size="sm" class="mt-1 line-clamp-2">{{ $page->excerpt }}</flux:text>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <x-frontend.sidebar :categories="$this->categories" :popular-posts="$this->popularPosts"
                :suggestions="$this->suggestions" />
        </div>
    </div>
</div>
