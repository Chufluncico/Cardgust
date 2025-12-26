<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Proyecto;
use App\Models\Glosario;
use App\Models\ProyectoItem;
use App\Services\CreateProyectoItem;
use Illuminate\Http\Request;

class ProyectoItemController extends Controller
{
    /**
     * Mostrar formulario de creación de mazo
     */
    public function createDeck(User $user, Proyecto $proyecto)
    {
        //$this->authorize('create', [ProyectoItem::class, $proyecto]);

        return view('proyectosItems.mazos.create', [
            'proyecto' => $proyecto,
            'owner' => $user,
        ]);
    }


    /**
     * Crear un mazo dentro de un proyecto
     */
    public function storeDeck(Request $request, Proyecto $proyecto)
    {
        // Permisos
        //$this->authorize('create', [ProyectoItem::class, $proyecto]);

        // Validación
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        // Crear item + mazo vía service
        app(CreateProyectoItem::class)->deck(
            $proyecto,
            $validated
        );

        // Redirección
        return redirect()
            ->route('proyectos.show', [$proyecto->user->username, $proyecto->slug])
            ->with('status', __('Deck created successfully'));
    }


    public function createGlossary(User $user, Proyecto $proyecto)
    {
        //$this->authorize('create', [ProjectItem::class, $proyecto]);

        return view('proyectosItems.glosarios.create', [
            'proyecto' => $proyecto,
            'owner' => $user,
        ]);
    }

    public function storeGlossary(Request $request, Proyecto $proyecto)
    {
        //$this->authorize('create', [ProjectItem::class, $proyecto]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        app(CreateProyectoItem::class)->glossary(
            $proyecto, 
            $validated
        );

        // Redirección
        return redirect()
            ->route('proyectos.show', [$proyecto->user->username, $proyecto->slug])
            ->with('status', __('Glossary created successfully'));
    }





}
