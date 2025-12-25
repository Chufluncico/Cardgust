<x-layouts.app :title="__('Dashboard')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl mb-6">

        <div class="relative flex mb-6 w-full">
            <flux:heading size="xl" level="1">{{ __('My projects') }}</flux:heading>
            <flux:button 
                href="{{ route('proyectos.create') }}"
                variant="primary" size="sm" class="ms-4">New project</flux:button>
        </div>
    

        <div class="grid auto-rows-min gap-4 md:grid-cols-4">

            @if ($proyectos->isEmpty())
                <flux:text>{{ __('Crea tu primer proyecto para empezar.') }}</flux:text>
            @else
                @foreach ($proyectos as $proyecto)
                    <x-elements.project-card :proyecto="$proyecto" class="h-full bg-[var(--color-accent-contrast)]"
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

        </div>


        <flux:separator variant="subtle" />
        

        <div class="relative flex mb-6 w-full">
            <flux:heading size="xl" level="1">{{ __('My pinned projects') }}</flux:heading>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            
        </div>


    </div>

</x-layouts.app>
