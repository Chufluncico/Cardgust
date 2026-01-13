<?php

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;


new class extends Component {
    
    public Proyecto $proyecto;
    public User $user;

    public string $name = '';
    public ?string $description = null;


    /**
     * Mount (se ejecuta al cargar la página)
     */
    public function mount(User $user, Proyecto $proyecto): void
    {
        // Validar que el proyecto pertenece al usuario de la URL osea que la URL es correcta
        if ($proyecto->user_id !== $user->id) {
            abort(404);
        }
    
        // Policy
        $this->authorize('update', $proyecto);

        $this->user = $user;
        $this->proyecto = $proyecto;

        // Inicializar formulario
        $this->name = $proyecto->name;
        $this->description = $proyecto->description;
    }


    /**
     * Guardar cambios
     */
    public function updateOld(): void
    {
        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('proyectos')
                    ->where(fn ($query) =>
                        $query->where('user_id', Auth::id())
                    )
                    ->ignore($this->proyecto->id),
            ],
            'description' => ['nullable', 'string'],
        ]);

        $this->proyecto->update($validated);

        $this->dispatch('project-updated', name: $this->proyecto->name);
    }


    public function update(): void
    {
        $validated = $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        // Regenerar slug desde el nombre
        $slug = Str::slug($validated['name']);

        $exists = Proyecto::where('user_id', $this->user->id)
            ->where('slug', $slug)
            ->where('id', '!=', $this->proyecto->id)
            ->exists();

        if ($exists) {
            $this->addError(
                'name',
                __('Ya existe otro proyecto con este nombre.')
            );
            return;
        }

        // Validar unicidad del slug por usuario, ignorando el proyecto actual
        /*
        validator(
            ['slug' => $slug],
            [
                'slug' => [
                    'required',
                    Rule::unique('proyectos', 'slug')
                        ->where(fn ($query) =>
                            $query->where('user_id', Auth::id())
                        )
                        ->ignore($this->proyecto->id),
                ],
            ],
            [
                'slug.unique' => __('Ya tienes otro proyecto con este nombre.'),
            ]
        )->validate();
        */

        // Actualizar proyecto
        $this->proyecto->update([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        // Emitir evento para feedback UI
        //$this->dispatch('project-updated', name: $this->proyecto->name, slug: $this->proyecto->slug);

        $this->redirectRoute(
            'proyectos.show',
            [$this->proyecto->user->username, $this->proyecto->slug],
            navigate: true
        );
    }



};
?>



<section class="max-w-3xl m-auto flex flex-col ggap-6 space-y-6">

    @include('partials.project-settings-heading')

    <x-settings.projectLayout
        :heading="__('Edit project')"
        :subheading="__('Update your project details')">

        <form wire:submit="update" class="space-y-6 w-full space-y-6">
            <!-- Project name -->
            <flux:field>    
                <flux:label badge="required">Project name</flux:label>  
                <flux:input.group>    
                    <flux:input.group.prefix>{{ $this->user->username }} / </flux:input.group.prefix>
                    <flux:input
                    wire:model.defer="name"
                    required
                    /> 
                </flux:input.group>
                <flux:error name="name" class="mt-0!" />
                
            </flux:field>

            <!-- Project description -->
            <flux:field>
                <flux:label>Description</flux:label>
                <flux:input
                wire:model.defer="description"
                /> 
                <flux:description class="mt-0!">255 characters max.</flux:description>
            </flux:field>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button size="sm" variant="primary" type="submit" class="w-full font-medium!" data-test="update-profile-button">
                        {{ __('Save') }}
                    </flux:button>
                </div>

                <x-action-message class="me-3" on="project-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

    </x-settings.projectLayout>

</section>
