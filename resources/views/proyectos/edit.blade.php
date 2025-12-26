<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
    :proyecto="$proyecto"
>

@switch($section)

    @case('general')
        <livewire:projectSettings.general :user="$owner" :proyecto="$proyecto" />
        @break

    @case('collaborators')
        <livewire:projectSettings.collaborators :user="$owner" :proyecto="$proyecto" />
        @break

@endswitch




</x-layouts.wide>
