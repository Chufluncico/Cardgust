<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
    :proyecto="$proyecto"
>

<section class="space-y-6 lg:px-8">
    @if ($owner->id === $proyecto->user_id)
    @php
        $icon = "folder";
        $iconVariant = "outline";
        $iconClass = "size-10 stroke-[var(--color-accent-content)] mt-1";
    @endphp
    @else
    @php
        $icon = "folder-git-2";
        $iconVariant = "outline";
        $iconClass = "size-10 stroke-[var(--color-accent-content)]";
    @endphp
    @endif
    
    {{-- Cabecera --}}
    <header class="space-y-1 flex place-items-center">
        <flux:icon name="{{ $icon }}" variant="{{ $iconVariant }}" class="{{ $iconClass }}"/>
        <span class="ms-2">
            <flux:heading size="xl" level="1">{{ $proyecto->name }}</flux:heading>
            <flux:text class="-mt-2">{{ $owner->username }}</flux:text>
        </span>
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
