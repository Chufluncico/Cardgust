<?php

namespace App\Models;

use App\Models\Proyecto;
use App\Models\ProyectoItem;
use App\Models\Carta;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Request;


class Mazo extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_item_id',
        'project_id',
        'name',
        'slug',
        'description',
        'schema',    
    ];

    protected $casts = [
        'schema' => 'array',
    ];


    /**
     * El mazo pertenece a un ProyectoItem (relación estructural)
     */
    public function proyectoItem()
    {
        return $this->belongsTo(ProyectoItem::class, 'project_item_id');
    }

    public function cartas()
    {
        return $this->hasMany(Carta::class, 'deck_id')
            ->orderBy('id');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'project_id');
    }


    /**
     * Esto es necesario para que resuelva correctamente la ruta de cada mazo
     */
    public function resolveRouteBindingOld($value, $field = null)
    {
        $proyecto = Request::route('proyecto');

        return $this->where(
                $field ?? 'slug',
                $value
            )
            ->where('project_id', $proyecto->id)
            ->firstOrFail();
    }


    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where(
            $field ?? 'slug',
            $value
        )->firstOrFail();
    }




}
