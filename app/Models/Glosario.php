<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ProyectoItem;


class Glosario extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'project_item_id',
        'description',
    ];

    /**
     * El mazo pertenece a un ProjectItem
     */
    public function item()
    {
        return $this->belongsTo(ProjectItem::class, 'project_item_id');
    }





}
