<?php

namespace App\Policies;

use App\Models\Torneo;
use App\Models\User;

class TorneoPolicy
{
    /**
     * Determina si el usuario puede ver cualquier torneo (Público).
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Determina si el usuario puede ver un torneo específico (Público).
     */
    public function view(?User $user, Torneo $torneo): bool
    {
        return true;
    }

    /**
     * Determina si el usuario es el dueño/organizador para gestionar el torneo.
     */
    public function update(User $user, Torneo $torneo): bool
    {
        return $user->id === $torneo->usuario_id;
    }

    /**
     * Determina si el usuario puede eliminar el torneo.
     */
    public function delete(User $user, Torneo $torneo): bool
    {
        return $user->id === $torneo->usuario_id;
    }
}