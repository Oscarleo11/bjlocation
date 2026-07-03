<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * Créer ou éditer une propriété (propriétaire uniquement)
     */
    public function create(User $user): bool
    {
        return $user->role === 'owner';
    }

    /**
     * Mettre à jour une propriété (propriétaire propriétaire seulement)
     */
    public function update(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }

    /**
     * Supprimer une propriété (propriétaire propriétaire seulement)
     */
    public function delete(User $user, Property $property): bool
    {
        return $user->id === $property->user_id;
    }
}
