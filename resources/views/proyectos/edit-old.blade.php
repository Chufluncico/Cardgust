<?php

use Livewire\Volt\Component;

new class extends Component {
    //
}; ?>


<x-layouts.wide
    :title="__('Cardgust') . ' - ' . $proyecto->name"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name],
    ]"
>
<section class="space-y-6">
    @include('partials.project-settings-heading')

    <x-projectSettings.layout :heading="__('General')" :subheading="__('General settings')">
        

        
    </x-settings.layout>
</section>

</x-layouts.wide>