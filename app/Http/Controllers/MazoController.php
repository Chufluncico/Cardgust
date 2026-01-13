<?php

namespace App\Http\Controllers;

use App\Actions\ProyectosItems\CreateProyectoItem;
use App\Models\Mazo;
use App\Models\User;
use App\Models\Proyecto;
use App\Models\ProyectoItem;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Auth\Access\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;




class MazoController extends Controller
{
    use AuthorizesRequests;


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

        return view('mazos.create', [
            'proyecto' => $proyecto,
            'owner' => $user,
        ]);
    }


    public function store(Request $request, User $user, Proyecto $proyecto)
    {
        $this->authorize('create', [ProyectoItem::class, $proyecto]);

        $validated = $request->validate(
            [
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('mazos', 'slug')
                        ->where('project_id', $proyecto->id),
                ],
                'description' => ['nullable', 'string', 'max:255'],
                'cardWidth'  => ['required', 'integer', 'min:100', 'max:10000'],
                'cardHeight' => ['required', 'integer', 'min:100', 'max:10000'],
                'background' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            ],
            [
                'name.required' => __('El nombre es obligatorio.'),
                'name.string'   => __('El nombre no es válido.'),
                'name.max'      => __('El nombre no puede superar los 255 caracteres.'),
                'name.unique'   => __('Ya existe un mazo con ese nombre en este proyecto.'),

                'description.string' => __('La descripción no es válida.'),
                'description.max'    => __('La descripción no puede superar los 255 caracteres.'),

                'cardWidth.required'  => __('El ancho del mazo es obligatorio.'),
                'cardHeight.required' => __('La altura del mazo es obligatoria.'),

                'background.regex' =>__('El formato de background no es correcto.'),
            ]
        );

        DB::transaction(function () use ($validated, $proyecto) {

            // 1️⃣ Crear ProyectoItem (igual que antes)
            $item = app(CreateProyectoItem::class)
                ->execute($proyecto, 'deck');

            // 2️⃣ Schema base del mazo (NUEVO)
            $schema = [
                'canvas' => [
                    'width'      => $validated['cardWidth'],
                    'height'     => $validated['cardHeight'],
                    'background' => $validated['background'],
                ],
                'fields' => [],
            ];

            // 3️⃣ Crear mazo
            Mazo::create([
                'project_item_id' => $item->id,
                'project_id'      => $proyecto->id,
                'name'        => $validated['name'],
                'slug'        => Str::slug($validated['name']),
                'description' => $validated['description'] ?? null,
                'schema' => $schema,
            ]);
        });

        return redirect()
            ->route('proyectos.show', [$proyecto->user->username, $proyecto->slug])
            ->with('success', __('Mazo creado'));
    }


    public function show(string $username, Proyecto $proyecto, Mazo $mazo)
    {
        // Seguridad: el mazo pertenece al proyecto
        abort_if($mazo->project_id !== $proyecto->id, 404);

        // (Opcional) Seguridad extra: el proyecto pertenece al username
        abort_if($proyecto->user->username !== $username, 404);

        return view('mazos.show', [
            'proyecto' => $proyecto,
            'owner'    => $proyecto->user,
            'mazo'     => $mazo,
        ]);
    }


    public function showDesign(string $username, Proyecto $proyecto, Mazo $mazo) 
    {
        // Seguridad: el mazo pertenece al proyecto
        abort_if($mazo->project_id !== $proyecto->id, 404);

        // (Opcional) validar usuario
        abort_if($proyecto->user->username !== $username, 404);

        return view('mazos.showDesign', compact('proyecto', 'mazo'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user, Proyecto $proyecto, Mazo $mazo, string $section)
    {
        if ($user->cannot('update', $proyecto)) {
            abort(403);
        }

        $sections = [
            'general',
            'format',
        ];

        if (! in_array($section, $sections, true)) {
            abort(404);
        }


        return view('mazos.edit', [
            'proyecto' => $proyecto,
            'owner' => $user,
            'mazo' => $mazo,
            'section' => $section,
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mazo $mazo)
    {
        //
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mazo $mazo)
    {
        //
    }






    
}
