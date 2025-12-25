<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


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












}
