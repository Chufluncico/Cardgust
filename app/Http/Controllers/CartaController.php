<?php

namespace App\Http\Controllers;

use App\Models\Carta;
use App\Models\Mazo;
use App\Models\User;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class CartaController extends Controller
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
    public function create(User $user, Proyecto $proyecto, Mazo $mazo)
    {
        // (opcional) comprobar coherencia
        // $mazo->project_id === $proyecto->id

        return view('cartas.create', [
            'user' => $user,
            'proyecto' => $proyecto,
            'mazo' => $mazo,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Carta $carta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user, Proyecto $proyecto, Mazo $mazo, Carta $carta)
    {
        return view('cartas.edit', [
            'proyecto' => $proyecto,
            'owner' => $user,
            'mazo' => $mazo,
            'carta' => $carta,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carta $carta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carta $carta)
    {
        //
    }
}
