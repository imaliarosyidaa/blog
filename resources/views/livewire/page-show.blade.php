<div>
    <div class="bg-sky-100 dark:bg-zinc-800">
        <div class="mx-auto max-w-6xl px-4 py-3 text-xs text-sky-950 dark:text-zinc-300">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item href="{{ route('home') }}">{{ __('Home') }}</flux:breadcrumbs.item>
                <flux:breadcrumbs.item>{{ $page->title }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>
        </div>
    </div>

    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="grid gap-12 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <article class="min-w-0">
                <flux:heading size="2xl" level="1">{{ $page->title }}</flux:heading>

                <div class="mt-3 border-b border-zinc-200 pb-4 text-xs text-zinc-500 dark:border-zinc-700 dark:text-zinc-400">
                    {{ __('Last updated :date', ['date' => $page->updated_at?->locale('id')->translatedFormat('d F Y')]) }}
                </div>

                <div class="article-content mt-8 max-w-none text-sm leading-7 text-zinc-700 dark:text-zinc-300">
                    {!! nl2br(e($page->content)) !!}
                </div>
            </article>

            <aside>
                <flux:heading size="sm" level="2" class="mb-4 uppercase tracking-wide">
                    {{ __('Other pages') }}
                </flux:heading>

                @if ($this->otherPages->isEmpty())
                    <flux:text size="sm">{{ __('No other published pages yet.') }}</flux:text>
                @else
                    <ul class="space-y-3">
                        @foreach ($this->otherPages as $otherPage)
                            <li wire:key="other-page-{{ $otherPage->id }}">
                                <flux:link href="{{ route('pages.show', $otherPage) }}" variant="subtle" class="text-sm">
                                    {{ $otherPage->title }}
                                </flux:link>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <div class="mt-8 rounded-xl bg-sky-50 p-4 dark:bg-zinc-800">
                    <flux:heading size="sm" level="2">{{ __('Looking for articles?') }}</flux:heading>
                    <flux:text size="sm" class="mt-1">
                        {{ __('Browse every published tutorial from the home page.') }}
                    </flux:text>
                    <flux:button :href="route('home')" size="sm" variant="primary" icon="home" class="mt-3">
                        {{ __('Go to articles') }}
                    </flux:button>
                </div>
            </aside>
        </div>
    </div>
</div>
