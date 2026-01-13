<x-layouts.wide
    :title="__('Cardgust') . 'Deck /'"
    :breadcrumbs="[
        ['label' => $proyecto->user->username, 'url' => route('explore') . '?user=' . $proyecto->user->username],
        ['label' => $proyecto->name, 'url' => route('proyectos.show', [$proyecto->user->username, $proyecto->slug])],
        ['label' => $mazo->name, 'url' => route('mazos.show', [$proyecto->user->username, $proyecto->slug, $mazo->slug])],
        ['label' => 'Template', 'url' => null],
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




    <livewire:decks.deckTemplate :mazo="$mazo" :proyecto="$proyecto" />





</x-layouts.wide>
