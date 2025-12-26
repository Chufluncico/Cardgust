<x-layouts.app.header 
    :title="$title ?? null" 
    :breadcrumbs="$breadcrumbs ?? null" 
    :proyecto="$proyecto ?? null"
>
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts.app.header>

