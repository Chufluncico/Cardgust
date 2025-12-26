<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
    :proyecto="$proyecto"
    :actions="[
        [
            'href' => route('proyectos.edit', [$proyecto->user->username, $proyecto->slug, 'general']),
            'icon' => 'cog-6-tooth',
            'iconVariant' => 'solid',
            'iconClass' => 'size-5',
            'texto' => 'Settings',
            'class'=> 'ms-2'
        ],
    ]"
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
                    <flux:menu.item href="{{ route('mazos.create', [$proyecto->user->username, $proyecto->slug]) }}" icon="square-3-stack-3d">Deck</flux:menu.item>
                    <flux:menu.item href="{{ route('glosarios.create', [$proyecto->user->username, $proyecto->slug]) }}" icon="table-cells">Glossary</flux:menu.item>
                    <flux:menu.item icon="plus">Gallery</flux:menu.item>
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
                    @forelse ($proyecto->items as $item)
                        <tr class="">
                        @switch($item->type)
                            @case('deck')
                                <td class="px-4 py-2 whitespace-nowrap flex">
                                    <flux:icon name="square-3-stack-3d" variant="outline" class="me-2"/>
                                    <flux:link href="#" variant="subtle">{{ $item->name }}</flux:link>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400">{{ $item->created_at }}</td>
                                @break
                            @case('glossary')
                                <td class="px-4 py-2 whitespace-nowrap flex">
                                    <flux:icon name="table-cells" variant="outline" class="me-2"/>
                                    <flux:link href="#" variant="subtle">{{ $item->name }}</flux:link>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400">{{ $item->created_at }}</td>
                                @break

                        @endswitch
                        </tr>
                    @empty
                        <tr class="">
                            <td class="px-4 py-2 italic text-[var(--color-accent-invert)] whitespace-nowrap">Nadaa que mostrar</td>
                            <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400"></td>
                        </tr>
                    @endforelse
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
