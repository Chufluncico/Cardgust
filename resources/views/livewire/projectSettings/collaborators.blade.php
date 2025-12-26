<?php

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;


new class extends Component {
    
    public Proyecto $proyecto;
    public User $user;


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
    }




};
?>



<section class="max-w-3xl m-auto flex flex-col ggap-6 space-y-6">

    @include('partials.project-settings-heading')

    <x-projectSettings.layout
        :heading="__('Manage collaborators')"
        :subheading="__('Modify permissions of your collaborators')">

        

    </x-projectSettings.layout>

</section>
