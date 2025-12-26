<?php

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;


new class extends Component {

    #[Layout('components.layouts.app.header-volt')]

    
    public Proyecto $proyecto;
    public User $user;

    public string $name = '';
    public ?string $description = null;

    public array $breadcrumbs = [];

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

        $this->breadcrumbs = [
            ['label' => $this->proyecto->user->username, 'url' => route('explore') . '?user=' . $this->user->username],
            ['label' => $this->proyecto->name],
        ];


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


    public function rendering(View $view): void
    {
        $view->title(__('Cardgust') . ' - ' . $this->proyecto->name);
 
        // ...
    }



};
?>



<div>


        <!-- Barra superior Desktop -->
        <flux:header class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">

            <flux:sidebar.toggle class="border border-zinc-400" size="sm" icon="bars-3" inset="left" />

            <a href="{{ route('dashboard') }}" class="ms-2 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                <x-app-logo title=""/>
            </a>

            

            @if (isset($breadcrumbs))
                <flux:breadcrumbs class="text-nowrapp whitespace-nowrap overflow-hidden text-ellipsis"> 
                    @foreach ($breadcrumbs as $breadcrumb)
                        @if (!$loop->last)
                            <flux:breadcrumbs.item href="{{ $breadcrumb['url'] }}" separator="slash" class="text-sm decoration-zinc-100!">{{ $breadcrumb['label'] }}</flux:breadcrumbs.item>
                        @else
                            <flux:breadcrumbs.item separator="slash" class="">
                            <flux:heading size="l" level="1" class="text-sm whitespace-nowrap overflow-hidden text-ellipsis">{{ $breadcrumb['label'] }}</flux:heading>
                            </flux:breadcrumbs.item>
                        @endif
                    @endforeach
                </flux:breadcrumbs>
            @endif            
            
            <flux:spacer />

            @if(isset($proyecto) && $proyecto->user_id == auth()->user()->id)
                <flux:button href="{{ route('proyectos.edit', [$proyecto->user->username, $proyecto->slug]) }}" icon="cog-6-tooth" iconVariant="outline" icon:class="size-5" size="sm" class="ms-2">Settings</flux:button>
            @elseif(isset($proyecto))
                <flux:button href="#" icon="pin" size="sm" class="ms-2">Pin</flux:button>
            @else
            @endif

        </flux:header>


        <!-- Sidebar en Desktop y en Movil -->
        <flux:sidebar sticky collapsible breakpoint="1000rem" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 h-full">
            
            <div class="flex justify-between lg:hiddenn">
                <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
                    <x-app-logo title=""/>
                </a>
                <flux:sidebar.toggle class="lg:hiddenn" icon="x-mark" />
            </div>
            
            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Projects')" class="grid">
                    <flux:navlist.item icon="home" :href="route('explore')" :current="request()->routeIs('explore')" wire:navigate>{{ __('Explore') }}</flux:navlist.item>
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <x-elements.profile-menu name iconTrailing="chevrons-up-down" position="bottom" align="end" />
            
        </flux:sidebar>

<flux:main>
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
            

            <div class="flex items-center justify-end gap-2">
                <flux:button href="{{ route('proyectos.show', [$this->user->username, $this->proyecto->slug]) }}" size="sm">
                    Cancel
                </flux:button>
                <flux:button type="submit" variant="primary" size="sm" class="font-medium!">
                    {{ __('Save') }}
                </flux:button>
            </div>


        </form>
    </x-projectSettings.layout>

</section>
</flux:main>


    </div>