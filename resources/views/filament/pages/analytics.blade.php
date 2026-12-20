<x-filament-panels::page>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($stats as $label => $value)
            <x-filament::section>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</span>
                    <span class="text-2xl font-semibold text-gray-950 dark:text-white">{{ $value }}</span>
                </div>
            </x-filament::section>
        @endforeach
    </div>

    <x-filament::section heading="Latest posts" class="mt-6">
        @if ($latestPosts->isEmpty())
            <p class="text-sm text-gray-500 dark:text-gray-400">No posts have been created yet.</p>
        @else
            <div class="divide-y divide-gray-100 dark:divide-white/10">
                @foreach ($latestPosts as $post)
                    <div wire:key="analytics-post-{{ $post->id }}" class="flex items-center justify-between gap-4 py-3">
                        <div>
                            <div class="font-medium text-gray-950 dark:text-white">{{ $post->title }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $post->user?->name ?? 'Unknown author' }}
                            </div>
                        </div>
                        <x-filament::badge :color="$post->status === 'published' ? 'success' : 'gray'">
                            {{ ucfirst($post->status) }}
                        </x-filament::badge>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-panels::page>
