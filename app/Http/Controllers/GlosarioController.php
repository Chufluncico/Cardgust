<?php

namespace App\Http\Controllers;

use App\Models\Mazo;
use App\Models\User;
use App\Models\Proyecto;
use App\Models\Glosario;
use App\Models\ProyectoItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

use App\Actions\ProyectosItems\CreateProyectoItem;



class GlosarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(User $user, Proyecto $proyecto)
    {
        //$this->authorize('create', [ProjectItem::class, $proyecto]);

        return view('glosarios.create', [
            'proyecto' => $proyecto,
            'owner' => $user,
        ]);
    }


    public function store(Request $request, User $user, Proyecto $proyecto)
    {
        abort_if($proyecto->user_id !== $user->id, 404);

        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255',
                    // Validamos la unicidad REAL: el slug que se va a generar
                    Rule::unique('glosarios', 'slug')
                    ->where('project_id', $proyecto->id),
                ],
                'description' => ['nullable', 'string', 'max:255',],
            ],
            [
                'name.required' => __('El nombre es obligatorio.'),
                'name.string'   => __('El nombre no es válido.'),
                'name.max'      => __('El nombre no puede superar los 255 caracteres.'),
                'name.unique'   => __('Ya existe un glosario con ese nombre en este proyecto.'),
                'description.string' => __('La descripción no es válida.'),
                'description.max'    => __('La descripción no puede superar los 255 caracteres.'),
            ]
        );

        DB::transaction(function () use ($validated, $proyecto, $request) {

            $item = app(CreateProyectoItem::class)
                ->execute($proyecto, 'glossary');

            Glosario::create([
                'project_item_id' => $item->id,
                'project_id'      => $proyecto->id,
                'name'        => $validated['name'],
                'slug'        => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
            ]);
        });


        return redirect()
            ->route('proyectos.show', [$proyecto->user->username, $proyecto->slug])
            ->with('success', 'Glosario creado');
    }


    public function show(string $username, Proyecto $proyecto, Glosario $glosario)
    {
        // Seguridad: el mazo pertenece al proyecto
        abort_if($glosario->project_id !== $proyecto->id, 404);

        // (Opcional) Seguridad extra: el proyecto pertenece al username
        abort_if($proyecto->user->username !== $username, 404);

        return view('glosarios.show', [
            'proyecto' => $proyecto,
            'owner'    => $proyecto->user,
            'glosario'     => $glosario,
        ]);
    }


    



}
