<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class ProyectoController extends Controller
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
    public function create(Request $request)
    {
        if ($request->user()->cannot('create', Proyecto::class)) {
            abort(403);
        }        
        
        return view('proyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->cannot('create', Proyecto::class)) {
            abort(403);
        }  

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('proyectos')->where(function ($query) { return $query->where('user_id', auth()->id());}),],
            'description' => ['nullable', 'string'],
        ],
        [
        'name.unique' => 'Ya tienes un proyecto con ese nombre.',
        ]);

        $proyecto = Proyecto::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route(
            'proyectos.show',
            [$proyecto->user->username, $proyecto->slug]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user, Proyecto $proyecto)
    {
        /*
        if ($proyecto->user_id !== $user->id) {
            abort(404);
        }
        */
        
        if ($user->cannot('view', $proyecto)) {
            abort(403);
        }

        /*
        $proyecto->load([
            'items.deck',
        ]);
        */
        
        //$this->authorize('view', $proyecto);
        //return view('proyectos.show', compact('proyecto'));
        return view('proyectos.show', [
            'proyecto' => $proyecto,
            'owner' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user, Proyecto $proyecto, string $section)
    {
        if ($user->cannot('update', $proyecto)) {
            abort(403);
        }
        //$this->authorize('update', $proyecto);
        //return view('proyectos.edit', compact('proyecto'));
        $sections = [
            'general',
            'collaborators',
        ];

        if (! in_array($section, $sections, true)) {
            abort(404);
        }

        return view('proyectos.edit', [
            'proyecto' => $proyecto,
            'owner' => $user,
            'section' => $section,
        ]);
        
        //return redirect()->route('profile');
        //return to_route('profile');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proyecto $proyecto)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user, Proyecto $proyecto)
    {
        if ($user->cannot('delete', $proyecto)) {
            abort(403);
        }

        $proyecto->delete(); // Soft delete

        return redirect()
            ->route('dashboard')
            ->with('status', 'Proyecto eliminado');
    }






}
