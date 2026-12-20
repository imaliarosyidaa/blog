<div>
    <div class="bg-sky-100 dark:bg-zinc-800">
        <div class="mx-auto max-w-6xl px-4 py-3 text-xs text-sky-950 dark:text-zinc-300">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('home') }}">{{ __('Home') }}</flux:breadcrumbs.item>

                @if ($post->category)
                    <flux:breadcrumbs.item href="{{ route('categories.show', $post->category) }}">
                        {{ $post->category->name }}
                    </flux:breadcrumbs.item>
                @elseif ($tag = $post->tags->first())
                    <flux:breadcrumbs.item href="{{ route('tags.show', $tag) }}">
                        {{ $tag->name }}
                    </flux:breadcrumbs.item>
                @else
                    <flux:breadcrumbs.item>{{ __('Artikel') }}</flux:breadcrumbs.item>
                @endif

                <flux:breadcrumbs.item>{{ $post->title }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="grid gap-12 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <article class="min-w-0">
                <flux:heading size="2xl" level="1" class="uppercase">
                    {{ $post->title }}
                </flux:heading>

                <div class="mt-3 flex flex-wrap items-center gap-3 border-b border-zinc-200 pb-4 text-xs text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                    @if ($post->category)
                        <a href="{{ route('categories.show', $post->category) }}">
                            <flux:badge size="sm" color="sky">{{ $post->category->name }}</flux:badge>
                        </a>
                    @endif

                    <span>{{ __('By :name', ['name' => $post->user?->name ?? __('Unknown author')]) }}</span>
                    <span aria-hidden="true">•</span>
                    <time datetime="{{ $post->published_at?->toDateTimeString() }}">
                        {{ $post->published_at?->locale('id')->translatedFormat('d F Y H:i') }}
                    </time>
                    <span aria-hidden="true">•</span>
                    <span>{{ trans_choice(':count menit baca|:count menit baca', $post->reading_time) }}</span>

                    @foreach ($post->tags as $tag)
                        <flux:badge size="sm" color="zinc">{{ $tag->name }}</flux:badge>
                    @endforeach
                </div>

                @if ($post->thumbnail_url)
                    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" width="1200" height="675"
                        fetchpriority="high"
                        class="mt-6 aspect-video h-auto max-h-[420px] w-full rounded-xl object-cover">
                @endif

                <div class="article-content mt-8 max-w-none text-sm leading-7 text-zinc-700 dark:text-zinc-300">
                    @if ($post->content !== strip_tags($post->content))
                        {!! $post->content !!}
                    @else
                        {!! nl2br(e($post->content)) !!}
                    @endif
                </div>

                <div class="mt-10 grid gap-6 border-t border-zinc-200 pt-6 sm:grid-cols-2 dark:border-zinc-700">
                    <div>
                        <flux:heading size="sm" level="2" class="uppercase">{{ __('Tags') }}:</flux:heading>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @forelse ($post->tags as $tag)
                                <a href="{{ route('tags.show', $tag) }}">
                                    <flux:badge color="sky">#{{ $tag->slug }}</flux:badge>
                                </a>
                            @empty
                                <flux:text size="sm">{{ __('No tags assigned.') }}</flux:text>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <flux:heading size="sm" level="2" class="uppercase">{{ __('Share') }}:</flux:heading>

                        <div class="mt-3 flex gap-2">
                            <flux:button size="sm" variant="outline" icon="link" x-data
                                x-on:click="navigator.clipboard.writeText(window.location.href)">
                                {{ __('Copy link') }}
                            </flux:button>
                            <flux:button size="sm" variant="outline" icon="arrow-top-right-on-square"
                                href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                                target="_blank" rel="noopener">
                                {{ __('Share') }}
                            </flux:button>
                        </div>
                    </div>
                </div>

                <section class="mt-12" aria-labelledby="related-heading">
                    <flux:heading id="related-heading" size="lg" level="2" class="border-b border-zinc-200 pb-3 dark:border-zinc-700">
                        {{ __('Baca Juga') }}
                    </flux:heading>

                    @if ($this->relatedPosts->isEmpty())
                        <x-frontend.empty-state icon="document-text" :title="__('No related articles yet')"
                            :description="__('More published articles will appear here.')" class="mt-6" />
                    @else
                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            @foreach ($this->relatedPosts as $relatedPost)
                                <a href="{{ route('articles.show', $relatedPost) }}"
                                    wire:key="related-{{ $relatedPost->id }}" class="group block">
                                    <x-frontend.post-thumbnail :post="$relatedPost"
                                        class="aspect-video h-auto w-full transition group-hover:opacity-90" />

                                    @if ($relatedPost->category)
                                        <flux:badge size="sm" color="sky" class="mt-3">{{ $relatedPost->category->name }}</flux:badge>
                                    @endif

                                    <flux:heading size="lg" level="3" class="mt-2 line-clamp-2 group-hover:text-sky-700! dark:group-hover:text-sky-400!">
                                        {{ $relatedPost->title }}
                                    </flux:heading>

                                    <flux:text size="sm" class="mt-1">
                                        {{ $relatedPost->published_at?->locale('id')->translatedFormat('d M Y') }} ·
                                        {{ trans_choice(':count menit baca|:count menit baca', $relatedPost->reading_time) }}
                                    </flux:text>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </section>

                <div class="mt-10">
                    <flux:button href="{{ route('home') }}" variant="outline" icon="arrow-left">
                        {{ __('Kembali ke daftar artikel') }}
                    </flux:button>
                </div>
            </article>

            <div class="space-y-10">
                <x-frontend.sidebar :categories="$this->categories" :popular-posts="$this->popularPosts"
                    :suggestions="$this->suggestions" />

                @if ($this->latestPages->isNotEmpty())
                    <section>
                        <flux:heading size="sm" level="2" class="mb-4 uppercase tracking-wide">
                            {{ __('Pages') }}
                        </flux:heading>

                        <ul class="space-y-3">
                            @foreach ($this->latestPages as $page)
                                <li wire:key="article-page-{{ $page->id }}">
                                    <flux:link href="{{ route('pages.show', $page) }}" variant="subtle" class="text-sm">
                                        {{ $page->title }}
                                    </flux:link>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        </div>
    </div>
</div>
