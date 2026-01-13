<?php

namespace App\Services;

use App\Models\Proyecto;
use App\Models\ProyectoItem;
use App\Models\Mazo;
use App\Models\Glosario;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CreateProyectoItem
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    protected function generateSlugOld(string $name): string
    {
        return Str::slug($name);
    }


    public function deckOld(Proyecto $proyecto, array $data): ProyectoItem
    {
        return DB::transaction(function () use ($proyecto, $data) {

            $item = $proyecto->items()->create([
                'type' => 'deck',
                'name' => $data['name'],
                'slug' => $this->generateSlug($data['name']),
                'is_public' => $data['is_public'] ?? true,
            ]);

            Mazo::create([
                'project_item_id' => $item->id,
                'description' => $data['description'] ?? null,
            ]);

            return $item;
        });
    }


    public function glossaryOld(Proyecto $proyecto, array $data): ProyectoItem
    {
        return DB::transaction(function () use ($proyecto, $data) {

            $item = $proyecto->items()->create([
                'type' => 'glossary',
                'name' => $data['name'],
                'slug' => $this->generateSlug($data['name']),
                'is_public' => $data['is_public'] ?? true,
            ]);

            Glosario::create([
                'project_item_id' => $item->id,
                'description' => $data['description'] ?? null,
            ]);

            return $item;
        });
    }




}
