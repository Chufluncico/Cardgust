<x-layouts.wide
    :title="__('Cardgust') . 'Card /'"
    :breadcrumbs="[
        ['label' => $proyecto->user->username, 'url' => route('explore') . '?user=' . $proyecto->user->username],
        ['label' => $proyecto->name, 'url' => route('proyectos.show', [$proyecto->user->username, $proyecto->slug])],
        ['label' => $mazo->name, 'url' => route('mazos.show', [$proyecto->user->username, $proyecto->slug, $mazo->slug])],
        ['label' => 'Card', 'url' => null],
    ]"
>




    <livewire:cards.edit wire:key="card-edit-{{ $carta->id }}" :mazo="$mazo" :proyecto="$proyecto" :carta="$carta"/>





</x-layouts.wide>
