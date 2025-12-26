<?php

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

use function Livewire\Volt\{layout};
//use Livewire\Attributes\{Layout};
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new #[Layout('components.layouts.wide', [
    'title' => 'Edit project',
    'breadcrumbs' => [],
    'proyecto' => $proyecto,
])] 
class extends Component {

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
    public function update(): void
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

        // Redirigir al proyecto
        $this->redirectRoute(
            'proyectos.show',
            [$this->user->username, $this->proyecto->slug]
        );
    }




};
?>

<section class="max-w-3xl m-auto flex flex-col ggap-6 space-y-6">
    @include('partials.project-settings-heading')

    <x-projectSettings.layout
        :heading="__('Edit project')"
        :subheading="__('Update your project details')">

        <form wire:submit="update" class="space-y-6 w-full space-y-6">

            <!-- Project name -->
            <flux:field>    
                <flux:label badge="required">Project name</flux:label>  
                <flux:input.group>    
                    <flux:input.group.prefix>{{ auth()->user()->username }} / </flux:input.group.prefix>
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
            

            <div class="flex items-center justify-end gap-2">
                <flux:button href="{{ route('proyectos.show', [$user->username, $proyecto->slug]) }}" size="sm">
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary" size="sm" class="font-medium!">
                    {{ __('Save') }}
                </flux:button>
            </div>


        </form>
    </x-projectSettings.layout>

</section>
