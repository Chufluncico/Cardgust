<x-layouts.wide
    :title="__('Cardgust') . 'New glossary'"
    :breadcrumbs="[
        ['label' => $owner->username, 'url' => route('explore') . '?user=' . $owner->username],
        ['label' => $proyecto->name, 'url' => route('proyectos.show', [$owner->username, $proyecto->slug])],
        ['label' => 'New glossary'],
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

    <form method="POST" action="{{ route('glosarios.store',[$proyecto->slug]) }}" class="max-w-xl m-auto flex flex-col gap-6">
        @csrf
        <div class="flex-1 self-stretch max-md:pt-6">
            <flux:heading size="xl" level="1">{{ __('Create a new glossary') }}</flux:heading>
            <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>
        </div>

        <flux:separator class="md:hidden" />
        <flux:separator variant="subtle" />

        <!-- Project name -->
        <flux:field>    
            <flux:label badge="required">Glossary name</flux:label>  
            <flux:input.group>    
                <flux:input
                name="name"
                :value="old('name')"
                type="text"
                required
                /> 
            </flux:input.group>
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
   
        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" size="sm" class="font-medium!">
                {{ __('Create glossary') }}
            </flux:button>
        </div>
    </form>

</section>

</x-layouts.wide>
