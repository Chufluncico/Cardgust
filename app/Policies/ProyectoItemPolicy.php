<?php

namespace App\Policies;

use App\Models\Proyecto;
use App\Models\User;
use App\Models\ProyectoItem;
use Illuminate\Auth\Access\Response;

class ProyectoItemPolicy
{
    /**
     * Ver un item
     */
    public function view(?User $user, ProyectoItem $item): bool
    {
        // Público → cualquiera
        if ($item->is_public) {
            return true;
        }

        // No autenticado
        if (! $user) {
            return false;
        }

        return $this->isOwnerOrCollaborator($user, $item->proyecto);
    }


    /**
     * Crear items dentro de un proyecto
     */
    public function create(User $user, Proyecto $proyecto): bool
    {
        return $this->isOwnerOrCollaborator($user, $proyecto);
    }


    /**
     * Editar un item
     */
    public function update(User $user, ProyectoItem $item): bool
    {
        return $this->isOwnerOrCollaborator($user, $item->proyecto);
    }


    /**
     * Borrar un item
     */
    public function delete(User $user, ProyectoItem $item): bool
    {
        return $this->isOwnerOrCollaborator($user, $item->proyecto);
    }


    /**
     * Comprobación común
     */
    protected function isOwnerOrCollaborator(User $user, Proyecto $proyecto): bool
    {
        if ($proyecto->user_id === $user->id) {
            return true;
        }

        // Placeholder para colaboradores (FASE futura)
        // return $proyecto->collaborators->contains($user);

        return false;
    }



}
