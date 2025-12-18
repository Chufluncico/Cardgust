@props([
    'icon' => null,
    'iconVariant' => null,
    'iconClass' => null,
    'href' => null,
    'size' => null,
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
        <flux:dropdown position="bottom" align="end" class="absolute top-2 right-2 z-20">
            <flux:button size="sm" variant="subtle" icon:trailing="ellipsis-vertical" class="text-[var(--color-accent-invert)] hover:text-[var(--color-accent-invert-hover)] rounded-full!"></flux:button>
            <flux:navmenu>
                <flux:navmenu.item href="#" icon="user">Account</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="building-storefront">Profile</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="credit-card">Billing</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="arrow-right-start-on-rectangle">Logout</flux:navmenu.item>
                <flux:navmenu.item href="#" icon="trash" variant="danger">Delete</flux:navmenu.item>
            </flux:navmenu>
        </flux:dropdown>
        <a href="{{ $href}}" >
            {{ $slot }}
        </a>
    </flux:card>
</div>