<?php

namespace App\Http\Controllers;

use App\Models\Mazo;
use App\Models\User;
use App\Models\ProyectoItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;



class MazoController extends Controller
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
        /*
        if ($request->user()->cannot('create', ProyectoItem::class)) {
            abort(403);
        }        
    */
        return view('mazos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->user()->cannot('create', Mazo::class)) {
            abort(403);
        }  

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $mazo = Mazo::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()->route(
            'mazos.show',
            [$mazo->user->username]
        );
    }

    /**
     * Display the specified resource.
     */
    public function show(Mazo $mazo)
    {
        if ($user->cannot('view', $mazo)) {
            abort(403);
        }

        return view('mazos.show', [
            'mazo' => $mazo,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mazo $mazo)
    {
        //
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
