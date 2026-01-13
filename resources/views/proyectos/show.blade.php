<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name, 'url' => null],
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


@if ($owner->id === $proyecto->user_id)
    @php
        $icon = "folder-open";
        $iconVariant = "outline";
        $iconClass = "size-8 stroke-[var(--color-accent-content)]";
    @endphp
@else
    @php
        $icon = "folder-git-2";
        $iconVariant = "outline";
        $iconClass = "size-8 stroke-[var(--color-accent-content)]";
    @endphp
@endif


<section class="w-full lg:px-8">

    <div class="relative flex items-center mb-6 w-full">
        <flux:icon name="{{ $icon }}" variant="{{ $iconVariant }}" class="{{ $iconClass }} me-2 text-[var(--color-zinc-500)] dark:text-[var(--color-white)]/80"/>
        <flux:heading size="xl" level="1" class="me-2">{{ $proyecto->name }}
        </flux:heading>
        <flux:button href="{{ route('proyectos.edit', [$proyecto->user->username, $proyecto->slug, 'general']) }}" icon="cog-6-tooth" size="sm" variant="ghost" iconClass="size-5"></flux:button>
    </div>
    <flux:separator variant="subtle" class="mb-6" />

</section>


<section class="flex items-start lg:px-8 max-md:flex-col gap-10">
    

    {{-- Contenido izquierdo --}}
    <div class="w-full">
  

        <div class="flex flex-row justify-end space-y-4">

            @can('update', $proyecto)
            <flux:input disabled as="button" href="https://google.com" size="sm" placeholder="Search..." icon="magnifying-glass" class="w-xs" />

            <flux:dropdown>
                <flux:tooltip content="Create new..." position="bottom">
                    <flux:button icon:trailing="chevron-down" size="sm" variant="primary" class="ms-2">Add element</flux:button>
                </flux:tooltip>
                <flux:menu>
                    <flux:menu.item href="{{ route('mazos.create', [$proyecto->user->username, $proyecto->slug]) }}" icon="gallery-horizontal-end" iconVariant="outline">Deck</flux:menu.item>
                    <flux:menu.item href="{{ route('glosarios.create', [$proyecto->user->username, $proyecto->slug]) }}" icon="table-properties">Glossary</flux:menu.item>
                    <flux:menu.item icon="images">Gallery</flux:menu.item>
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
                    @forelse ($proyecto->proyectoItems as $proyectoItem)
                        <tr class="">
                        @switch($proyectoItem->type)
                            @case('deck')
                                <td class="px-4 py-2 whitespace-nowrap flex items-center">
                                    <flux:icon name="gallery-horizontal-end" variant="outline" class="me-2 size-5"/>
                                    <flux:link
                                        href="{{ route('mazos.show', [
                                            'user'     => $proyecto->user->username,
                                            'proyecto' => $proyecto->slug,
                                            'mazo'     => $proyectoItem->mazo->slug,
                                        ]) }}"
                                        variant="subtle"
                                    >
                                        {{ $proyectoItem->mazo->name }}
                                    </flux:link>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400">{{ $proyectoItem->mazo->created_at }}</td>
                                @break
                            @case('glossary')
                                <td class="px-4 py-2 whitespace-nowrap flex items-center">
                                    <flux:icon name="table-properties" variant="outline" class="me-2 size-5"/>
                                    <flux:link
                                        href="{{ route('glosarios.show', [
                                            'user'     => $proyecto->user->username,
                                            'proyecto' => $proyecto->slug,
                                            'glosario'     => $proyectoItem->glosario->slug,
                                        ]) }}"
                                        variant="subtle"
                                    >
                                        {{ $proyectoItem->glosario->name }}
                                    </flux:link>
                                </td>
                                <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400">{{ $proyectoItem->glosario->created_at }}</td>
                                @break
                        @endswitch
                        </tr>
                    @empty
                        <tr class="">
                            <td class="px-4 py-2 italic text-[var(--color-accent-invert)] whitespace-nowrap">Nada que mostrar</td>
                            <td class="px-4 py-2 whitespace-nowrap text-right text-xs text-zinc-600 dark:text-zinc-400"></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
    

    {{-- BARRA LATERAL DERECHA --}}
    <div class="w-full md:w-md">
        <flux:heading size="lg" class="font-semibold">About</flux:heading>
        @if ($proyecto->description)
            <div class="italic text-[var(--color-accent-invert)]">
                {{ $proyecto->description }}
            </div>
        @else
            <flux:text class="text-base italic mt-2">No description, website, or topics provided.</flux:text>
        @endif
    </div>

</section>

</x-layouts.wide>
