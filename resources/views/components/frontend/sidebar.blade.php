@props(['categories', 'popularPosts', 'suggestions'])

<aside class="space-y-10">
    <section aria-labelledby="sidebar-categories">
        <flux:heading id="sidebar-categories" size="sm" level="2" class="mb-4 uppercase tracking-wide">
            {{ __('Category') }}
        </flux:heading>

        @if ($categories->isEmpty())
            <flux:text size="sm">{{ __('No categories yet.') }}</flux:text>
        @else
            <ul class="space-y-3">
                @foreach ($categories as $category)
                    <li wire:key="sidebar-category-{{ $category->id }}">
                        <flux:link href="{{ route('categories.show', $category) }}" variant="subtle"
                            class="flex items-center justify-between gap-3 text-sm">
                            <span>{{ $category->name }}</span>
                            <flux:badge size="sm" color="sky">{{ $category->posts_count }}</flux:badge>
                        </flux:link>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section aria-labelledby="sidebar-popular">
        <flux:heading id="sidebar-popular" size="sm" level="2" class="mb-4 uppercase tracking-wide">
            {{ __('Most Popular') }}
        </flux:heading>

        @if ($popularPosts->isEmpty())
            <flux:text size="sm">{{ __('No articles yet.') }}</flux:text>
        @else
            <div class="space-y-4">
                @foreach ($popularPosts as $post)
                    <article wire:key="sidebar-popular-{{ $post->id }}" class="flex items-center gap-3">
                        <x-frontend.post-thumbnail :post="$post" class="h-14 w-20" />

                        <div class="min-w-0">
                            <flux:link href="{{ route('articles.show', $post) }}" variant="subtle"
                                class="line-clamp-2 text-sm">
                                {{ $post->title }}
                            </flux:link>
                            <flux:text size="xs" class="mt-1">
                                {{ $post->published_at?->locale('id')->translatedFormat('d M Y') }} ·
                                {{ trans_choice(':count menit baca|:count menit baca', $post->reading_time) }}
                            </flux:text>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section aria-labelledby="sidebar-suggestions">
        <flux:heading id="sidebar-suggestions" size="sm" level="2" class="mb-4 uppercase tracking-wide">
            {{ __('Suggestions') }}
        </flux:heading>

        @if ($suggestions->isEmpty())
            <flux:text size="sm">{{ __('No suggestions yet.') }}</flux:text>
        @else
            <ul class="space-y-3">
                @foreach ($suggestions as $post)
                    <li wire:key="sidebar-suggestion-{{ $post->id }}">
                        <flux:link href="{{ route('articles.show', $post) }}" variant="subtle"
                            class="line-clamp-2 text-sm">
                            {{ $post->title }}
                        </flux:link>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="rounded-xl bg-sky-50 p-4 dark:bg-zinc-800">
        <flux:heading size="sm" level="2">{{ __('Manage content') }}</flux:heading>
        <flux:text size="sm" class="mt-1">
            {{ __('Publish articles, pages, and tags from the admin panel.') }}
        </flux:text>
        <flux:button :href="route('filament.admin.pages.dashboard')" size="sm" variant="primary" icon="cog-6-tooth"
            class="mt-3">
            {{ __('Open admin') }}
        </flux:button>
    </section>
</aside>
