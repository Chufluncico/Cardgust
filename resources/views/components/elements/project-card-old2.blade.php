@props([
    'icon' => null,
    'iconVariant' => null,
    'iconClass' => null,
    'href' => null,
    'size' => null,
    'proyecto' => null,
])

@php
    $iconVariant = $iconVariant
        ?? $attributes->pluck('icon:variant')
        ?? 'outline';
@endphp

@php
    $iconClass = $iconClass
        ?? $attributes->pluck('icon:class');
@endphp


<div class="relative">
    <flux:card :size="$size" :icon="$icon" :iconVariant="$iconVariant" :iconClass="$iconClass" {{ $attributes }}>
        @can('update', $proyecto)
        <flux:dropdown position="bottom" align="end" class="absolute top-2 right-2 z-5">
            <flux:button size="sm" variant="subtle" icon:trailing="ellipsis-vertical" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)] rounded-full!"></flux:button>
            <flux:navmenu>
                <flux:navmenu.item href="{{ route('proyectos.edit', [$proyecto->user->username, $proyecto->slug]) }}" icon="pencil-square">Edit</flux:navmenu.item>
                @can('update', $proyecto)
                <flux:navmenu.item href="{{ route('proyectos.destroy', [$proyecto->user->username, $proyecto->slug]) }}" icon="trash" variant="danger">Delete</flux:navmenu.item>
                <form
                    method="POST"
                    action="{{ route('proyectos.destroy', [$proyecto->user->username, $proyecto->slug]) }}"
                    onsubmit="return confirm('¿Seguro que quieres eliminar este proyecto?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="text-red-600 text-sm">
                        Eliminar proyecto
                    </button>
                </form>
                @endcan
            </flux:navmenu>
        </flux:dropdown>
        @else
        <span class="absolute top-2 right-2 z-5">
        <flux:button href="#" size="sm" variant="subtle" icon:trailing="bookmark-plus" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)] rounded-full! hover:bg-transparent!"></flux:button>
        </span>
        @endcan
        <a href="{{ $href}}" >

            {{ $slot }}
        </a>
    </flux:card>
</div>