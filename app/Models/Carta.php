<?php

namespace App\Models;

use App\Models\Mazo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Request;



class Carta extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'deck_id',
        'name',
        'slug',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];



    public function mazo()
    {
        return $this->belongsTo(Mazo::class, 'deck_id');
    }



    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where(
            $field ?? 'slug',
            $value
        )->firstOrFail();
    }


}
