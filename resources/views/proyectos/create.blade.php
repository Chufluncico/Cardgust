<x-layouts.wide
    :title="__('Cardgust') . 'New project'"
    :breadcrumbs="[
        ['label' => 'New project'],
    ]"
>

<section class="space-y-6">

    <form method="POST" action="{{ route('proyectos.store') }}" class="max-w-2xl m-auto flex flex-col gap-6">
            @csrf

        <flux:heading size="xl" level="1">{{ __('Create a new project') }}
            <flux:text class="font-normal">{{ __('Crea tu primer proyecto para empezar.') }}</flux:text></flux:heading>

            <!-- Project name -->
            <flux:field>    
                <flux:label badge="required" class="mb-1!">Project name</flux:label>  
                <flux:input.group>    
                    <flux:input.group.prefix>{{ auth()->user()->username }} / </flux:input.group.prefix>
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
                <flux:label class="mb-1!">Description</flux:label>
                <flux:input
                name="description"
                :value="old('description')"
                type="text"
                /> 
                <flux:description class="mt-0!">255 characters max.</flux:description>
            </flux:field>
       

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" size="sm" class="" data-test="register-user-button">
                    {{ __('Create project') }}
                </flux:button>
            </div>
        </form>

</section>

</x-layouts.wide>
