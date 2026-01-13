<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name, 'url' => route('proyectos.show', [$owner->username, $proyecto->slug])],
        ['label' => 'Settings', 'url' => null],
    ]"
    :proyecto="$proyecto"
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
        <livewire:projects.settings.general :user="$owner" :proyecto="$proyecto" />
        @break

    @case('collaborators')
        <livewire:projects.settings.collaborators :user="$owner" :proyecto="$proyecto" />
        @break

@endswitch




</x-layouts.wide>
