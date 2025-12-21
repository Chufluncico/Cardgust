<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

class ExploreController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('explore', compact('proyectos'));
    }









}
