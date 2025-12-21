<x-layouts.app :title="__('Dashboard')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl mb-6">

        <div class="relative mb-6 w-full">
            <flux:heading size="xl" level="1" class="inline-flex">{{ __('My projects') }}</flux:heading>
            <flux:button variant="primary" size="sm" class="ms-2">New project</flux:button>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-4">

            @if ($proyectos->isEmpty())
                <p class="text-sm text-muted-foreground">
                    Crea tu primer proyecto para empezar.
                </p>
            @else
                @foreach ($proyectos as $proyecto)
                    <x-elements.project-card :proyecto="$proyecto" class="bg-[var(--color-accent-contrast)]"
                        icon="folder-open"
                        icon:variant="outline"
                        icon:class="size-8 stroke-[var(--color-accent-content)]"
                        href="{{ route('proyectos.show', [$proyecto->user->username, $proyecto->slug]) }}"
                        size="md"
                    >
                        <flux:heading level="2" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)]">
                            {{ $proyecto->name }}
                        </flux:heading>
                    </x-elements.project-card>
                @endforeach
            @endif

            <x-elements.project-card class="bg-[var(--color-accent-contrast)]"
                icon="folder-open"
                icon:variant="outline"
                icon:class="size-8 stroke-[var(--color-accent)]"
                href="#"
                size="md"
            >
                <flux:heading level="2" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)]">
                    Titulo del proyecto
                </flux:heading>
            </x-elements.project-card>

            <x-elements.project-card
                href="#"
                size="sm"
            />

            <x-elements.project-card
                icon="folder-open"
                href="#"
            />

            <x-elements.project-card
                icon="bolt"
                icon:variant="micro"
                href="#"
                size="lg"
            />        

        </div>

    
        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>

        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>

        <div class="relative mb-6 w-full">
            <flux:heading size="xl" level="1">{{ __('My bookmarked projects') }}</flux:heading>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="relative rounded-xl">
                <flux:card size="sm" icon="folder-git-2" icon:variant="micro" class="border dark:border-zinc-700 bg-[var(--color-accent-contrast)]">
                    <flux:dropdown position="bottom" align="end" class="absolute top-2 right-2 z-20">
                        <flux:button size="sm" variant="subtle" icon:trailing="ellipsis-vertical" class="text-[var(--color-zinc-500)] hover:text-[var(--color-zinc-800)] dark:text-[var(--color-white)]/80 hover:dark:text-[var(--color-white)] rounded-full!"></flux:button>
                        <flux:navmenu>
                            <flux:navmenu.item href="#" icon="user">Account</flux:navmenu.item>
                            <flux:navmenu.item href="#" icon="building-storefront">Profile</flux:navmenu.item>
                            <flux:navmenu.item href="#" icon="credit-card">Billing</flux:navmenu.item>
                            <flux:navmenu.item href="#" icon="arrow-right-start-on-rectangle">Logout</flux:navmenu.item>
                            <flux:navmenu.item href="#" icon="trash" variant="danger">Delete</flux:navmenu.item>
                        </flux:navmenu>
                    </flux:dropdown>
                    <a href="#" >
                        <flux:heading level="2" class="text-[var(--color-zinc-500)] hover:text-[var(--color-zinc-800)] dark:text-[var(--color-white)]/80 hover:dark:text-[var(--color-white)]">Titulo del proyecto en el que estoy colaborando</flux:heading>
                    </a>
                </flux:card>
            </div>
            
            <x-elements.project-card class="bg-[var(--color-accent-contrast)]"
                icon="folder-git-2"
                icon:variant="outline"
                icon:class="size-8"
                href="#"
                size="md"
            >
                <flux:heading level="2" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)]">
                    Titulo del proyecto
                </flux:heading>
            </x-elements.project-card>

            <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
            </div>
        </div>
        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <x-placeholder-pattern class="absolute inset-0 size-full stroke-gray-900/20 dark:stroke-neutral-100/20" />
        </div>

    </div>

</x-layouts.app>
