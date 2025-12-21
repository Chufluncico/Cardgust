<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800 overflow-auto">

        <!-- Barra lateral Desktop -->
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 h-full">
            <div class="flex justify-between lg:hidden">
                <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                    <x-app-logo title=""/>
                </a>
                <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />
            </div>
            <a href="{{ route('dashboard') }}" class="max-lg:hidden me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo title="Cardgust" />
            </a>
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Projects')" class="grid">
                    <flux:navlist.item icon="telescope" :href="route('explore')" :current="request()->routeIs('explore')" wire:navigate>{{ __('Explore') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>
            <flux:spacer />
            <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist>
            <x-elements.profile-menu name dropdownClass="hidden lg:block" iconTrailing="chevrons-up-down" position="bottom" align="end" />
        </flux:sidebar>


        <!-- Barra superior movil -->
        <flux:header class="lg:hidden border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden border border-zinc-400" size="sm" icon="bars-3" inset="left" />
            <a href="{{ route('dashboard') }}" class="ms-2 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo title=""/>
            </a>
            
            <flux:heading size="l" level="1" class="px-1 text-sm">{{ $title }}</flux:heading>
                
            <flux:spacer />
            <x-elements.profile-menu :chevron="false" dropdownClass="lg:hidden" position="top" align="start" />
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
