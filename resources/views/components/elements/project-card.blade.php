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
                <flux:navmenu.item href="{{ route('proyectos.edit', [$proyecto->user->username, $proyecto->slug, 'general']) }}" icon="pencil-square">Edit</flux:navmenu.item>
                @can('update', $proyecto)
                <x-elements.project-delete :proyecto="$proyecto" />
                @endcan
            </flux:navmenu>
        </flux:dropdown>
        @else
        <span class="absolute top-2 right-2 z-5">
            <flux:tooltip content="Pin this project to your dashboard" position="top">
                <flux:button href="#" size="sm" variant="subtle" icon:trailing="pin" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)] rounded-full! hover:bg-transparent!"></flux:button>
            </flux:tooltip>
        </span>
        @endcan
        <a href="{{ $href}}" >

            {{ $slot }}
        </a>
    </flux:card>
</div>