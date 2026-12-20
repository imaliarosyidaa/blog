<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
    @stack('styles')
</head>

<body class="min-h-screen bg-white font-sans antialiased dark:bg-zinc-900">
    <flux:header container class="border-b border-sky-900/30 bg-[#0875a6] dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="text-white lg:hidden" icon="bars-2" inset="left" />

        <x-app-logo class="text-white" sidebar />

        <flux:navbar class="-mb-px max-lg:hidden">
            <flux:navbar.item :href="route('home')" :current="request()->routeIs('home')"
                class="flex flex-wrap gap-x-5 gap-y-2 text-xs text-white!">
                {{ __('Home') }}
            </flux:navbar.item>

            <flux:navbar.item :href="route('home')" :current="request()->routeIs('')"
                class="flex flex-wrap gap-x-5 gap-y-2 text-xs text-white!">
                {{ __('Tutorial Ngoding') }}
            </flux:navbar.item>

            <flux:navbar.item :href="route('home')" :current="request()->routeIs('')"
                class="flex flex-wrap gap-x-5 gap-y-2 text-xs text-white!">
                {{ __('Solusi Error') }}
            </flux:navbar.item>

            <flux:navbar.item :href="route('home')" :current="request()->routeIs('')"
                class="flex flex-wrap gap-x-5 gap-y-2 text-xs text-white!">
                {{ __('Artikel') }}
            </flux:navbar.item>

            @foreach ($navigationPages->take(4) as $page)
                <flux:navbar.item icon="document-text" :href="route('pages.show', $page)"
                    :current="request()->route('page')?->is($page) ?? false"
                    class="text-white/80! hover:text-white!">
                    {{ $page->title }}
                </flux:navbar.item>
            @endforeach
        </flux:navbar>

        <flux:spacer />

        <flux:navbar class="me-1.5 space-x-0.5 py-0!">
            <flux:button :href="route('filament.admin.pages.dashboard')" variant="subtle" icon="cog-6-tooth"
                class="text-white!">
                {{ __('Admin') }}
            </flux:button>
        </flux:navbar>
    </flux:header>

    <flux:sidebar sticky collapsible="mobile"
        class="border-e border-sky-900/30 bg-[#06648f] dark:border-zinc-700 dark:bg-zinc-900 lg:hidden">
        <flux:sidebar.header>
            <flux:sidebar.brand href="{{ route('home') }}" name="Kitab Coding" class="text-white!" />
            <flux:sidebar.collapse class="text-white" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group :heading="__('Menu')" class="grid">
                <flux:sidebar.item :href="route('home')" :current="request()->routeIs('home')"
                    class="text-white/80!">
                    {{ __('Home') }}
                </flux:sidebar.item>

                @foreach ($navigationPages as $page)
                    <flux:sidebar.item icon="document-text" :href="route('pages.show', $page)"
                        :current="request()->route('page')?->is($page) ?? false"
                        class="text-white/80!">
                        {{ $page->title }}
                    </flux:sidebar.item>
                @endforeach
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:sidebar.spacer />

        <flux:sidebar.nav>
            <flux:sidebar.item icon="cog-6-tooth" :href="route('filament.admin.pages.dashboard')"
                class="text-white/80!">
                {{ __('Admin panel') }}
            </flux:sidebar.item>
        </flux:sidebar.nav>
    </flux:sidebar>

    {{ $slot }}

    <footer class="mt-16 bg-[#0875a6] text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <x-app-logo class="h-8 w-auto" />
            <p class="mt-1 text-sm text-sky-100">
                    {{ __('Tutorial pemrograman yang lengkap dan mudah dipahami.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
                <a href="{{ route('home') }}" class="text-sky-100 hover:text-white">{{ __('Home') }}</a>
            <a href="{{ route('home') }}" class="text-sky-100 hover:text-white">{{ __('Tutorial Ngoding') }}</a>
                <a href="{{ route('home') }}" class="text-sky-100 hover:text-white">{{ __('Solusi Error') }}</a>
                <a href="{{ route('home') }}" class="text-sky-100 hover:text-white">{{ __('Artikel') }}</a>
    
                @foreach ($navigationPages->take(3) as $page)
                    <a href="{{ route('pages.show', $page) }}" class="text-sky-100 hover:text-white">
                        {{ $page->title }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="border-t border-white/10 py-4">
            <div class="mx-auto max-w-6xl px-4 text-xs text-sky-100">
                &copy; {{ now()->year }} Kitab Coding. {{ __('All rights reserved.') }}
            </div>
        </div>
    </footer>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @stack('scripts')
    @livewireScripts
    @fluxScripts
</body>

</html>
