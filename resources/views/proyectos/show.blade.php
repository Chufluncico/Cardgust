<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
    :proyecto="$proyecto"
>

<section class="flex items-start lg:px-8 max-md:flex-col gap-10">
    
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
    

    {{-- Contenido izquierdo --}}
    <div class="w-full">
        <div class="flex flex-row justify-end space-y-4">

            @can('update', $proyecto)
            <flux:input disabled as="button" href="https://google.com" size="sm" placeholder="Search..." icon="magnifying-glass" class="w-xs" />

            <flux:dropdown>
                <flux:tooltip content="Create new..." position="bottom">
                    <flux:button icon:trailing="chevron-down" size="sm" variant="primary" class="ms-2">Add new</flux:button>
                </flux:tooltip>
                <flux:menu>
                    <flux:menu.item icon="square-3-stack-3d">deck</flux:menu.item>
                    <flux:menu.item icon="plus">New glosary</flux:menu.item>
                    <flux:menu.item icon="plus">New gallery</flux:menu.item>
                </flux:menu>
            </flux:dropdown>
            @endcan
        </div>


        <div class="flex overflow-x-auto rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800">

            <table class="min-w-full table-auto divide-y-1 divide-zinc-200 dark:divide-zinc-700">
                <thead class="ltr:text-left rtl:text-right bg-[var(--color-accent-contrast)] text-zinc-600 dark:text-zinc-400 text-xs">
                  <tr class="">
                    <th class="px-4 py-3 whitespace-nowrap">Element</th>
                    <th class="px-4 py-3 whitespace-nowrap text-right">Created at</th>
                  </tr>
                </thead>

                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                  <tr class="">
                    <td class="px-4 py-2 whitespace-nowrap">Nandor the Relentless</td>
                    <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400">04/06/1262</td>
                  </tr>

                  <tr class="">
                    <td class="px-4 py-2 whitespace-nowrap">Nandor the Relentless</td>
                    <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400">04/06/1262</td>
                  </tr>
                </tbody>
            </table>

        </div>
    </div>
    

    {{-- Barra lateral derecha --}}
    <div class="w-full md:w-md">
        <flux:heading size="lg" class="font-semibold">About</flux:heading>
        @if ($proyecto->description)
            <div class="prose max-w-none">
                {{ $proyecto->description }}
            </div>
        @else
            <flux:text class="text-base italic mt-2">No description, website, or topics provided.</flux:text>
        @endif
    </div>

</section>

</x-layouts.wide>
