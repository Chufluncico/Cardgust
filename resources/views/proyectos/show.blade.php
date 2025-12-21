<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
>

<section class="space-y-6">

    {{-- Cabecera --}}
    <header class="space-y-1">
        <flux:heading size="xl" level="1">{{ $proyecto->name }}</flux:heading>

        <p class="text-sm text-muted-foreground">
            Proyecto de
            <span class="font-medium">
                {{ $owner->username }}
            </span>
        </p>
    </header>

    {{-- Descripción --}}
    @if ($proyecto->description)
        <div class="prose max-w-none">
            {{ $proyecto->description }}
        </div>
    @endif

    {{-- Acciones --}}
    <div class="flex gap-4 pt-4">
        @can('update', $proyecto)
            <a
                href="{{ route('proyectos.edit', [$owner->username, $proyecto->slug]) }}"
                class="underline text-sm"
            >
                Editar proyecto
            </a>
        @endcan
    </div>

    {{-- Contenido futuro --}}
    <div class="pt-8 border-t">
        <p class="text-sm text-muted-foreground">
            Aquí se mostrarán las cartas del proyecto.
        </p>
    </div>

</section>

</x-layouts.wide>
