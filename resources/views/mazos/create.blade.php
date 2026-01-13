<x-layouts.wide
    :title="__('Cardgust') . 'New deck'"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name, 'url' => route('proyectos.show', [$owner->username, $proyecto->slug])],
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


<section class="space-y-6">

    <form method="POST" action="{{ route('mazos.store', [Auth::user(), $proyecto]) }}" class="max-w-xl m-auto flex flex-col gap-6">
        @csrf
        <div class="flex-1 self-stretch max-md:pt-6">
            <flux:heading size="xl" level="1">{{ __('Create a new deck') }}</flux:heading>
            <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>
        </div>

        <flux:separator variant="subtle" />

        <!-- Project name -->
        <flux:field>    
            <flux:label badge="required">Deck name</flux:label>  
            <flux:input
                name="name"
                :value="old('name')"
                type="text"
                required
            /> 
            <flux:error name="name" class="mt-0!" />
        </flux:field>

        <flux:field>
            <flux:label>Description</flux:label>
            <flux:input
            name="description"
            :value="old('description')"
            type="text"
            placeholder="Sort description of this deck"
            /> 
            <flux:description class="mt-0!">255 characters max.</flux:description>
        </flux:field>

        <livewire:decks.settings.deckPresetSelector />

        <flux:field>
            <flux:label>Background color</flux:label>
            <flux:input name="background" type="color" />
        </flux:field>

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" size="sm" class="font-medium!">
                {{ __('Create deck') }}
            </flux:button>
        </div>
    </form>

</section>

</x-layouts.wide>
