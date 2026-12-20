@props(['post', 'class' => 'h-20 w-28'])

@if ($post->thumbnail_url)
    <img src="{{ $post->thumbnail_url }}" alt="{{ $post->title }}" loading="lazy"
        class="shrink-0 rounded-lg object-cover {{ $class }}">
@else
    <div
        class="flex shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-sky-100 to-sky-200 text-sky-500 dark:from-zinc-700 dark:to-zinc-800 dark:text-zinc-500 {{ $class }}">
        <flux:icon name="photo" class="size-6" />
    </div>
@endif
