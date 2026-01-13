<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Proyecto;
use App\Models\Mazo;
use App\Models\Glosario;


class ProyectoItem extends Model
{
    protected $table = 'proyectos_items';

    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'type',
        'is_public',
    ];

    /**
     * El item pertenece a un proyecto
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class);
    }


    public function mazo()
    {
        return $this->hasOne(Mazo::class, 'project_item_id');
    }


    public function glosario()
    {
        return $this->hasOne(Glosario::class, 'project_item_id');
    }




}
