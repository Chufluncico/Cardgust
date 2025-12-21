<x-layouts.app.header :title="$title ?? null" :breadcrumbs="$breadcrumbs ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts.app.header>
