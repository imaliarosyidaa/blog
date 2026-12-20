@props(['icon' => 'information-circle', 'title' => null, 'description' => null])

<div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-zinc-300 px-6 py-10 text-center dark:border-zinc-700">
    <flux:icon name="{{ $icon }}" class="mb-3 size-8 text-zinc-400" />

    @if ($title)
        <flux:heading size="sm" level="3">{{ $title }}</flux:heading>
    @endif

    @if ($description)
        <flux:text size="sm" class="mt-1 max-w-sm">{{ $description }}</flux:text>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-4">{{ $slot }}</div>
    @endif
</div>
