<?php

use App\Models\Proyecto;
use App\Models\User;
use App\Models\Mazo;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;


new class extends Component {
    
    public Proyecto $proyecto;
    public User $user;
    public Mazo $mazo;

    public string $name = '';
    public ?string $description = null;


    /**
     * Mount (se ejecuta al cargar la página)
     */
    public function mount(User $user, Proyecto $proyecto, Mazo $mazo): void
    {
        if ($proyecto->user_id !== $user->id || $mazo->project_id !== $proyecto->id) {
            abort(404);
        }
    
        // Policy
        $this->authorize('update', $mazo);

        $this->user = $user;
        $this->proyecto = $proyecto;

        // Inicializar formulario
        $this->name = $mazo->name;
        $this->description = $mazo->description;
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

        $exists = Mazo::where('project_id', $this->proyecto->id)
            ->where('slug', $slug)
            ->where('id', '!=', $this->mazo->id)
            ->exists();

        if ($exists) {
            $this->addError(
                'name',
                __('Ya existe otro mazo con este nombre en este proyecto.')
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
                    Rule::unique('mazos', 'slug')
                        ->where(fn ($query) =>
                            $query->where('project_id', $this->proyecto->id)
                        )
                        ->ignore($this->mazo->id),
                ],
            ],
            [
                'slug.unique' => __('Ya tienes otro mazo con este nombre.'),
            ]
        )->validate();
        */

        // Actualizar proyecto
        $this->mazo->update([
            'name'        => $validated['name'],
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
        ]);

        
        $this->redirectRoute(
            'mazos.show',
            [$this->user->username, $this->proyecto->slug, $this->mazo->slug],
            navigate: true
        );
    }



};
?>



<section class="max-w-3xl m-auto flex flex-col ggap-6 space-y-6">

    @include('partials.deck-settings-heading')

    <x-settings.deckLayout
        :heading="__('Edit deck')"
        :subheading="__('Update your deck details')">

        <form wire:submit="update" class="space-y-6 w-full space-y-6">
            <!-- Deck name -->
            <flux:field>    
                <flux:label badge="required">Deck name</flux:label>  
                <flux:input.group>    
                    <flux:input.group.prefix>{{ $this->proyecto->name }} / </flux:input.group.prefix>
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

    </x-settings.deckLayout>

</section>
