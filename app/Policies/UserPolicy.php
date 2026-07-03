<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Vérifier si l'utilisateur est propriétaire
     */
    public function isOwner(User $user): bool
    {
        return $user->role === 'owner';
    }

    /**
     * Vérifier si l'utilisateur n'est pas propriétaire (= locataire ou admin)
     */
    public function isNotOwner(User $user): bool
    {
        return $user->role !== 'owner';
    }
}
