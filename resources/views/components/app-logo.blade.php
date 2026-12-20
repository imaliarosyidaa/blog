
@props([
    'sidebar' => false,
])

@if ($sidebar)
    <flux:sidebar.brand {{ $attributes }}>
        <x-slot name="logo">
            <img
                src="{{ asset('logo.png') }}"
                alt="Kitab Coding"
                class="h-8 w-auto object-contain"
            />
        </x-slot>

        <x-slot name="name">
            <span class="font-bold text-white">
                Kitab Coding
            </span>
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand {{ $attributes }}>
        <x-slot name="logo">
            <img
                src="{{ asset('logo.png') }}"
                alt="Kitab Coding"
                class="h-8 w-auto object-contain"
            />
        </x-slot>

        <x-slot name="name">
            <span class="font-bold text-white">
                Kitab Coding
            </span>
        </x-slot>
    </flux:brand>
@endif
