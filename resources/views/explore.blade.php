<x-layouts.app :title="__('Explore')">

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl mb-6">

        <div class="relative flex mb-6 w-full">
            <flux:heading size="xl" level="1">{{ __('Explore projects') }}</flux:heading>
        </div>

        <div class="grid auto-rows-min gap-4 md:grid-cols-4">

            @if ($proyectos->isEmpty())
                <p class="text-sm text-muted-foreground">
                    No hay proyectos que explorar.
                </p>
            @else
                @foreach ($proyectos as $proyecto)
                    <x-elements.project-card :proyecto="$proyecto" class="h-full bg-[var(--color-accent-contrast)]"
                        icon="folder-open"
                        icon:variant="outline"
                        icon:class="size-8 stroke-[var(--color-accent-content)]"
                        href="{{ route('proyectos.show', [$proyecto->user->username, $proyecto->slug]) }}"
                        size="md"
                    >
                        <flux:text>{{ '@' }}{{ $proyecto->user->username }}</flux:text>
                        <flux:heading level="2" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)]">
                            {{ $proyecto->name }}
                        </flux:heading>
                    </x-elements.project-card>
                @endforeach
            @endif

        </div>

    </div>

</x-layouts.app>
