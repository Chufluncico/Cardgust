<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name, 'url' => route('proyectos.show', [$owner->username, $proyecto->slug])],
        ['label' => $mazo->name, 'url' => route('mazos.show', [$proyecto->user->username, $proyecto->slug, $mazo->slug])],
        ['label' => 'Settings', 'url' => null],
    ]"
    :actions="[
        [
            'href' => route('proyectos.show', [$proyecto->user->username, $proyecto->slug]),
            'icon' => '',
            'texto' => 'Volver',
            'class'=> 'ms-2'
        ],
    ]"
>


@switch($section)

    @case('general')
        <livewire:decks.settings.general :user="$owner" :proyecto="$proyecto" :mazo="$mazo" />
        @break

    @case('format')
        <livewire:decks.settings.format :user="$owner" :proyecto="$proyecto" :mazo="$mazo" />
        @break

@endswitch

    

    




</x-layouts.wide>
