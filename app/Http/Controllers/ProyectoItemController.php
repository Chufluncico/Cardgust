<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Proyecto;
use App\Models\Glosario;
use App\Models\Mazo;
use App\Models\ProyectoItem;
use App\Services\CreateProyectoItem;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;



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
        $slug = Str::slug($request->input('name'));

        $exists = $proyecto->items()
            ->where('type', 'deck')
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'name' => __('Ya existe un mazo con ese nombre en este proyecto.'),
                ])
                ->withInput();
        }

        // Validación
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
        ],
        [
            'name.required' => __('El nombre del mazo es obligatorio.'),
            'name.max' => __('El nombre del mazo no puede superar los 255 caracteres.'),
            'description.max' => __('La descripción no puede superar los 255 caracteres.'),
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
        $slug = Str::slug($request->input('name'));

        $exists = $proyecto->items()
            ->where('type', 'glossary')
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'name' => __('Ya existe un glosario con ese nombre en este proyecto.'),
                ])
                ->withInput();
        }

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string', 'max:255'],
            ],
            [
                'name.required' => __('El nombre del glosario es obligatorio.'),
                'name.max' => __('El nombre del glosario no puede superar los 255 caracteres.'),
                'description.max' => __('La descripción no puede superar los 255 caracteres.'),
            ]
        );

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
