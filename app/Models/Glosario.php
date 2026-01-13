<?php

namespace App\Models;

use App\Models\ProyectoItem;
use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Glosario extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_item_id',
        'project_id',
        'name',
        'slug',
        'description',
    ];

    /**
     * El mazo pertenece a un ProjectItem
     */
    public function proyectoItem()
    {
        return $this->belongsTo(ProjectItem::class, 'project_item_id');
    }

    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'project_id');
    }

    /**
     * Esto es necesario para que resuelva correctamente la ruta de cada glosario
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $proyecto = Request::route('proyecto');

        return $this->where(
                $field ?? 'slug',
                $value
            )
            ->where('project_id', $proyecto->id)
            ->firstOrFail();
    }




}
