<x-layouts.app.collapse
    :title="$title ?? null" 
    :breadcrumbs="$breadcrumbs ?? null" 
    :proyecto="$proyecto ?? null"
    :actions="$actions ?? null"
>
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts.app.header>

