<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800 overflow-auto">


        <!-- Barra superior Desktop -->
        <flux:header class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">

            <flux:sidebar.toggle class="border border-zinc-400" size="sm" icon="bars-3" inset="left" />

            <a href="{{ route('dashboard') }}" class="ms-2 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo title=""/>
            </a>

            @if (isset($breadcrumbs))
                <flux:breadcrumbs class="text-nowrapp whitespace-nowrap overflow-hidden text-ellipsis"> 
                    @foreach ($breadcrumbs as $breadcrumb)
                        @if (!$loop->last)
                            <flux:breadcrumbs.item href="{{ $breadcrumb['url'] }}" separator="slash" class="text-sm decoration-zinc-100!">{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
                        @else
                            <flux:breadcrumbs.item separator="slash" class="">
                            <flux:heading size="l" level="1" class="text-sm whitespace-nowrap overflow-hidden text-ellipsis">{{ $breadcrumb['label'] }}</flux:heading>
                            </flux:breadcrumbs.item>
                        @endif
                    @endforeach
                </flux:breadcrumbs>
            @endif            
            
            <flux:spacer />

            @if(isset($proyecto) && $proyecto->user_id == auth()->user()->id)
                @if(request()->routeIs('proyectos.edit'))
                    <flux:button href="{{ route('proyectos.show', [$proyecto->user->username, $proyecto->slug]) }}" size="sm" class="ms-2">Volver</flux:button>
                @else
                    <flux:button href="{{ route('proyectos.edit', [$proyecto->user->username, $proyecto->slug, 'general']) }}" icon="cog-6-tooth" iconVariant="outline" icon:class="size-5" size="sm" class="ms-2">Settings</flux:button>
                @endif
            @elseif(isset($proyecto))
                <flux:button href="#" icon="pin" size="sm" class="ms-2">Pin</flux:button>
            @else
            @endif

        </flux:header>


        <!-- Sidebar en Desktop y en Movil -->
        <flux:sidebar sticky collapsible breakpoint="1000rem" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 h-full">
            
            <div class="flex justify-between lg:hiddenn">
                <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                    <x-app-logo title=""/>
                </a>
                <flux:sidebar.toggle class="lg:hiddenn" icon="x-mark" />
            </div>
            
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Projects')" class="grid">
                    <flux:navlist.item icon="home" :href="route('explore')" :current="request()->routeIs('explore')" wire:navigate>{{ __('Explore') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <x-elements.profile-menu name iconTrailing="chevrons-up-down" position="bottom" align="end" />
            
        </flux:sidebar>


        {{ $slot }}


        @fluxScripts
    </body>
</html>