<?php

namespace App\Actions\ProyectosItems;

use App\Models\Proyecto;
use App\Models\ProyectoItem;
//use Illuminate\Support\Str;
//use Illuminate\Validation\ValidationException;

class CreateProyectoItem
{
    public function execute(Proyecto $proyecto, string $type): ProyectoItem
    {
        return ProyectoItem::create([
            'project_id' => $proyecto->id,
            'type'       => $type,
        ]);
    }




}
