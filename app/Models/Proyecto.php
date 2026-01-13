<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\ProyectoItem;
use App\Models\Mazo;


class Proyecto extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'description',
    ];

    /**
     * El proyecto pertenece a un usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proyectoItems()
    {
        return $this->hasMany(ProyectoItem::class, 'project_id')
            ->orderBy('id');
    }

    public function mazos()
    {
        return $this->hasMany(Mazo::class, 'project_id');
    }












}
